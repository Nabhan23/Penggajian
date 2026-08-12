<?php

namespace App\Http\Controllers;

use App\Http\Requests\PayrollRequest;
use App\Models\Allowance;
use App\Models\Deduction;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\PayrollDetail;
use App\Models\SalarySlip;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PayrollController extends Controller
{
    public function index(Request $request)
    {
        $query = Payroll::with(['employee', 'department', 'position']);
        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        $payrolls = $query->paginate(10);
        $employees = Employee::all();
        return view('payrolls.index', compact('payrolls', 'employees'));
    }

    public function create()
    {
        $employees = Employee::where('status', 'active')->get();
        $allowances = Allowance::where('is_active', true)->get();
        $deductions = Deduction::where('is_active', true)->get();
        return view('payrolls.create', compact('employees', 'allowances', 'deductions'));
    }

    public function store(PayrollRequest $request)
    {
        $data = $request->validated();
        $employee = Employee::findOrFail($data['employee_id']);
        $allowanceTotal = 0;
        $deductionTotal = 0;

        $payroll = Payroll::create([
            'payroll_number' => 'PAY-' . strtoupper(Str::random(8)),
            'employee_id' => $employee->id,
            'department_id' => $employee->department_id,
            'position_id' => $employee->position_id,
            'month' => $data['month'],
            'year' => $data['year'],
            'base_salary' => $employee->base_salary,
            'allowance_total' => $allowanceTotal,
            'bonus_total' => $data['bonus_total'] ?? 0,
            'deduction_total' => $deductionTotal,
            'tax' => $data['tax'] ?? 0,
            'bpjs' => $data['bpjs'] ?? 0,
            'net_salary' => $employee->base_salary + $allowanceTotal + ($data['bonus_total'] ?? 0) - $deductionTotal - ($data['tax'] ?? 0) - ($data['bpjs'] ?? 0),
            'status' => $data['status'],
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        if (!empty($data['allowances'])) {
            foreach ($data['allowances'] as $allowanceData) {
                $allowance = Allowance::find($allowanceData['allowance_id']);
                $allowanceTotal += $allowanceData['amount'];
                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'type' => 'allowance',
                    'name' => $allowance->name,
                    'amount' => $allowanceData['amount'],
                    'reference_type' => Allowance::class,
                    'reference_id' => $allowance->id,
                ]);
            }
        }

        if (!empty($data['deductions'])) {
            foreach ($data['deductions'] as $deductionData) {
                $deduction = Deduction::find($deductionData['deduction_id']);
                $deductionTotal += $deductionData['amount'];
                PayrollDetail::create([
                    'payroll_id' => $payroll->id,
                    'type' => 'deduction',
                    'name' => $deduction->name,
                    'amount' => $deductionData['amount'],
                    'reference_type' => Deduction::class,
                    'reference_id' => $deduction->id,
                ]);
            }
        }

        $payroll->update([
            'allowance_total' => $allowanceTotal,
            'deduction_total' => $deductionTotal,
            'net_salary' => $payroll->base_salary + $allowanceTotal + ($data['bonus_total'] ?? 0) - $deductionTotal - ($data['tax'] ?? 0) - ($data['bpjs'] ?? 0),
        ]);

        return redirect()->route($this->getRoutePrefix() . 'payrolls.index')->with('success', 'Penggajian berhasil dibuat.');
    }

    public function show(Payroll $payroll)
    {
        $payroll->load(['employee', 'department', 'position', 'details']);
        return view('payrolls.show', compact('payroll'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2099',
        ]);

        DB::beginTransaction();

        try {
            // Hapus payroll lama untuk periode ini (jika ada), lalu regenerate dengan data terbaru
            $existingPayrolls = Payroll::where('month', $request->month)
                ->where('year', $request->year)
                ->get();

            $overwriteCount = $existingPayrolls->count();
            if ($existingPayrolls->isNotEmpty()) {
                foreach ($existingPayrolls as $oldPayroll) {
                    $oldPayroll->details()->delete();
                    $oldPayroll->salarySlip?->delete();
                    $oldPayroll->delete();
                }
            }

            $employees = Employee::where('status', 'active')->get();
            $allowances = Allowance::where('is_active', true)->get();
            $deductions = Deduction::where('is_active', true)->get();

            foreach ($employees as $employee) {
                $allowanceTotal = 0;
                $deductionTotal = 0;

                foreach ($allowances as $allowance) {
                    $allowanceTotal += $allowance->amount;
                }

                foreach ($deductions as $deduction) {
                    $deductionTotal += $deduction->amount;
                }

                $netSalary = $employee->base_salary + $allowanceTotal - $deductionTotal;

                $payroll = Payroll::create([
                    'payroll_number' => 'PAY-' . strtoupper(Str::random(8)),
                    'employee_id' => $employee->id,
                    'department_id' => $employee->department_id,
                    'position_id' => $employee->position_id,
                    'month' => $request->month,
                    'year' => $request->year,
                    'base_salary' => $employee->base_salary,
                    'allowance_total' => $allowanceTotal,
                    'bonus_total' => 0,
                    'deduction_total' => $deductionTotal,
                    'tax' => 0,
                    'bpjs' => 0,
                    'net_salary' => $netSalary,
                    'status' => 'draft',
                    'created_by' => Auth::id(),
                    'updated_by' => Auth::id(),
                ]);

                // Simpan detail tunjangan
                foreach ($allowances as $allowance) {
                    PayrollDetail::create([
                        'payroll_id' => $payroll->id,
                        'type' => 'allowance',
                        'name' => $allowance->name,
                        'amount' => $allowance->amount,
                        'reference_type' => Allowance::class,
                        'reference_id' => $allowance->id,
                    ]);
                }

                // Simpan detail potongan
                foreach ($deductions as $deduction) {
                    PayrollDetail::create([
                        'payroll_id' => $payroll->id,
                        'type' => 'deduction',
                        'name' => $deduction->name,
                        'amount' => $deduction->amount,
                        'reference_type' => Deduction::class,
                        'reference_id' => $deduction->id,
                    ]);
                }
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Gagal generate payroll: ' . $e->getMessage());
            return back()->with('error', 'Gagal generate payroll: ' . $e->getMessage());
        }

        // Notify admin/HRD that payroll was generated (outside transaction)
        try {
            $notifUsers = User::whereHas('role', fn($q) => $q->whereIn('slug', ['hrd', 'admin']))->get();
            foreach ($notifUsers as $u) {
                if ($u->id === Auth::id()) continue;
                Notification::create([
                    'user_id' => $u->id,
                    'type' => 'payroll_generated',
                    'data' => [
                        'month' => $request->month,
                        'year' => $request->year,
                        'generated_by' => Auth::user()->name,
                        'employee_count' => $employees->count(),
                        'overwrite_count' => $overwriteCount,
                    ],
                    'link' => route($u->role->slug . '.payrolls.index', ['month' => $request->month, 'year' => $request->year]),
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal membuat notifikasi generate: ' . $e->getMessage());
        }

        $msg = 'Penggajian periode ' . sprintf('%02d', $request->month) . '/' . $request->year . ' berhasil digenerate untuk ' . $employees->count() . ' karyawan.';
        if ($overwriteCount > 0) {
            $msg .= ' Data lama (' . $overwriteCount . ' payroll) telah diperbarui.';
        }

        return back()->with('success', $msg);
    }

    public function markPaid(Payroll $payroll)
    {
        $payroll->update([
            'status' => 'paid',
            'payment_date' => now()->toDateString(),
            'updated_by' => Auth::id(),
        ]);

        // Auto-create salary slip jika belum ada
        $existingSlip = SalarySlip::where('payroll_id', $payroll->id)->first();
        if (!$existingSlip) {
            SalarySlip::create([
                'payroll_id' => $payroll->id,
                'slip_number' => 'SLIP-' . strtoupper(Str::random(8)),
                'is_sent' => false,
            ]);
        }

        // Notify employee
        try {
            $employeeUser = $payroll->employee?->user;
            if ($employeeUser) {
                Notification::create([
                    'user_id' => $employeeUser->id,
                    'type' => 'payroll_paid',
                    'data' => [
                        'employee_name' => $payroll->employee->full_name,
                        'month' => $payroll->month,
                        'year' => $payroll->year,
                        'net_salary' => $payroll->net_salary,
                        'payroll_id' => $payroll->id,
                    ],
                    'link' => route('employee.salary-slips.index'),
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal membuat notifikasi gaji: ' . $e->getMessage());
        }

        return back()->with('success', 'Penggajian berhasil ditandai sebagai dibayar.');
    }
}
