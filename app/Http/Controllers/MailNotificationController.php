<?php

namespace App\Http\Controllers;

use App\Mail\PayrollPaid;
use App\Mail\SalarySlipNotification;
use App\Models\Payroll;
use App\Models\SalarySlip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MailNotificationController extends Controller
{
    /**
     * Send payroll paid notification to employee via email.
     */
    public function sendPayrollNotification(Payroll $payroll)
    {
        $employee = $payroll->employee;

        if (!$employee || !$employee->email) {
            return back()->with('error', 'Email karyawan tidak tersedia.');
        }

        try {
            Mail::to($employee->email)->send(new PayrollPaid($payroll));

            $payroll->update([
                'is_notified' => true,
                'notified_at' => now(),
            ]);

            return back()->with('success', 'Notifikasi email gaji berhasil dikirim ke ' . $employee->email);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    /**
     * Send salary slip notification to employee via email (with PDF).
     */
    public function sendSlipNotification(SalarySlip $salarySlip)
    {
        $employee = $salarySlip->payroll->employee;

        if (!$employee || !$employee->email) {
            return back()->with('error', 'Email karyawan tidak tersedia.');
        }

        try {
            Mail::to($employee->email)->send(new SalarySlipNotification($salarySlip));

            $salarySlip->update([
                'is_sent' => true,
                'sent_at' => now(),
            ]);

            return back()->with('success', 'Slip gaji berhasil dikirim ke ' . $employee->email);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal mengirim email: ' . $e->getMessage());
        }
    }

    /**
     * Send bulk salary slip notifications for a given period (admin/HRD).
     */
    public function sendBulkSlipNotification(Request $request)
    {
        $request->validate([
            'month' => 'nullable|integer|min:1|max:12',
            'year' => 'nullable|integer|min:2020|max:2099',
        ]);

        $query = SalarySlip::with(['payroll.employee', 'payroll.department', 'payroll.position', 'payroll.details']);

        if ($request->filled('month')) {
            $query->whereHas('payroll', fn($q) => $q->where('month', $request->month));
        }
        if ($request->filled('year')) {
            $query->whereHas('payroll', fn($q) => $q->where('year', $request->year));
        }

        $slips = $query->get();

        if ($slips->isEmpty()) {
            return back()->with('error', 'Tidak ada slip gaji untuk periode ini.');
        }

        $sent = 0;
        $failed = 0;

        foreach ($slips as $slip) {
            $employee = $slip->payroll->employee;
            if (!$employee || !$employee->email) {
                $failed++;
                continue;
            }

            try {
                Mail::to($employee->email)->send(new SalarySlipNotification($slip));
                $slip->update([
                    'is_sent' => true,
                    'sent_at' => now(),
                ]);
                $sent++;
            } catch (\Exception $e) {
                $failed++;
            }
        }

        $message = "Berhasil mengirim {$sent} slip gaji.";
        if ($failed > 0) {
            $message .= " {$failed} gagal (email tidak tersedia atau error).";
        }

        return back()->with('success', $message);
    }
}
