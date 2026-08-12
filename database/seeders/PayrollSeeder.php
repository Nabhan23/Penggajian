<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Payroll;
use App\Models\Employee;
use App\Models\PayrollDetail;
use App\Models\Allowance;
use App\Models\Deduction;
use Illuminate\Support\Str;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();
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

            $payroll = Payroll::create([
                'payroll_number' => 'PAY-' . strtoupper(Str::random(8)),
                'employee_id' => $employee->id,
                'department_id' => $employee->department_id,
                'position_id' => $employee->position_id,
                'month' => now()->month,
                'year' => now()->year,
                'base_salary' => $employee->base_salary,
                'allowance_total' => $allowanceTotal,
                'bonus_total' => 0,
                'deduction_total' => $deductionTotal,
                'tax' => 0,
                'bpjs' => 0,
                'net_salary' => $employee->base_salary + $allowanceTotal - $deductionTotal,
                'status' => 'paid',
                'payment_date' => now()->toDateString(),
                'created_by' => 1,
                'updated_by' => 1,
            ]);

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
    }
}
