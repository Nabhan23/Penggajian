<?php

namespace App\Http\Controllers;

use App\Models\Payroll;
use App\Models\SalarySlip;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

class SalarySlipController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = SalarySlip::with(['payroll.employee', 'payroll.department', 'payroll.position']);
        if ($user->role->slug !== 'admin' && $user->role->slug !== 'hrd') {
            $query->whereHas('payroll', function ($q) use ($user) {
                $q->where('employee_id', $user->employee->id);
            });
        }
        if ($request->filled('month')) {
            $query->whereHas('payroll', fn($q) => $q->where('month', $request->month));
        }
        if ($request->filled('year')) {
            $query->whereHas('payroll', fn($q) => $q->where('year', $request->year));
        }
        $slips = $query->paginate(10);
        return view('salary-slips.index', compact('slips'));
    }

    public function show(SalarySlip $salarySlip)
    {
        $salarySlip->load('payroll.employee', 'payroll.department', 'payroll.position', 'payroll.details');
        return view('salary-slips.show', compact('salarySlip'));
    }

    public function mySlips(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }
        $slips = SalarySlip::with('payroll')
            ->whereHas('payroll', fn($q) => $q->where('employee_id', $employee->id))
            ->paginate(10);
        return view('salary-slips.index', compact('slips'));
    }

    public function myShow(SalarySlip $salarySlip)
    {
        $employee = Auth::user()->employee;
        if (!$employee || $salarySlip->payroll->employee_id !== $employee->id) {
            abort(403);
        }
        $salarySlip->load('payroll.employee', 'payroll.department', 'payroll.position', 'payroll.details');
        return view('salary-slips.show', compact('salarySlip'));
    }

    /**
     * Download individual salary slip PDF (admin/HRD access)
     */
    public function downloadSlip(SalarySlip $salarySlip)
    {
        $salarySlip->load('payroll.employee', 'payroll.department', 'payroll.position', 'payroll.details');
        $pdf = Pdf::loadView('salary-slips.pdf', compact('salarySlip'))->setPaper('a4');
        $salarySlip->update([
            'is_sent' => true,
            'sent_at' => now(),
        ]);
        return $pdf->download('slip-gaji-' . $salarySlip->slip_number . '.pdf');
    }

    /**
     * Download individual salary slip (employee access)
     */
    public function download(SalarySlip $salarySlip)
    {
        $employee = Auth::user()->employee;
        if (!$employee || $salarySlip->payroll->employee_id !== $employee->id) {
            abort(403);
        }
        return $this->downloadSlip($salarySlip);
    }

    /**
     * Download all salary slips as ZIP (admin/HRD only)
     */
    public function downloadAll(Request $request)
    {
        $user = Auth::user();
        if ($user->role->slug !== 'admin') {
            abort(403, 'Hanya admin yang dapat mengunduh semua slip gaji.');
        }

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

        // If only one slip, download directly
        if ($slips->count() === 1) {
            $slip = $slips->first();
            return $this->downloadSlip($slip);
        }

        if (!class_exists('ZipArchive')) {
            // Fallback: download first slip directly if ZIP not available
            $slip = $slips->first();
            return $this->downloadSlip($slip);
        }

        // Create ZIP file
        $zipFileName = 'slip-gaji-' . now()->format('Y-m-d_Hi') . '.zip';
        $zipPath = storage_path('app/temp/' . $zipFileName);

        if (!is_dir(storage_path('app/temp'))) {
            mkdir(storage_path('app/temp'), 0755, true);
        }

        $zip = new ZipArchive();
        if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
            return back()->with('error', 'Gagal membuat file ZIP.');
        }

        foreach ($slips as $slip) {
            $pdf = Pdf::loadView('salary-slips.pdf', ['salarySlip' => $slip])->setPaper('a4');
            $pdfPath = storage_path('app/temp/slip-' . $slip->slip_number . '.pdf');
            file_put_contents($pdfPath, $pdf->output());
            $zip->addFile($pdfPath, 'slip-gaji-' . $slip->slip_number . '.pdf');

            $slip->update([
                'is_sent' => true,
                'sent_at' => now(),
            ]);
        }

        $zip->close();

        // Cleanup temp files
        foreach ($slips as $slip) {
            $pdfPath = storage_path('app/temp/slip-' . $slip->slip_number . '.pdf');
            if (file_exists($pdfPath)) {
                unlink($pdfPath);
            }
        }

        return response()->download($zipPath, $zipFileName)->deleteFileAfterSend(true);
    }
}
