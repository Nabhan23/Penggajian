<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\Payroll;
use App\Models\Allowance;
use App\Models\Deduction;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::where('status', 'active')->get();

        if ($employees->isEmpty()) {
            $this->command->warn('Tidak ada employee aktif. Jalankan employees:backfill dulu.');
            return;
        }

        // --- ABSENSI (7 hari terakhir) ---
        $statuses = ['present', 'present', 'present', 'present', 'present', 'sick', 'absent'];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            foreach ($employees as $emp) {
                $status = $statuses[array_rand($statuses)];
                $checkIn = sprintf('0%d:%02d', rand(7, 8), rand(0, 59));
                $checkOut = sprintf('1%d:%02d', rand(6, 7), rand(0, 59));

                Attendance::firstOrCreate(
                    ['employee_id' => $emp->id, 'date' => $date],
                    [
                        'status' => $status,
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                    ]
                );
            }
        }
        $this->command->info('✅ Absensi: ' . Attendance::count() . ' record dibuat');

        // --- CUTI ---
        $activeEmps = $employees->filter(fn($e) => $e->status === 'active');
        if ($activeEmps->count() >= 2) {
            // Create leaves with different statuses
            $leaveStatuses = ['pending', 'approved', 'approved', 'rejected'];
            foreach ($activeEmps as $i => $emp) {
                $status = $leaveStatuses[$i % count($leaveStatuses)];
                Leave::create([
                    'employee_id' => $emp->id,
                    'start_date' => now()->addDays(rand(1, 10))->toDateString(),
                    'end_date' => now()->addDays(rand(3, 7))->toDateString(),
                    'reason' => ['Cuti tahunan', 'Cuti sakit', 'Keperluan keluarga', 'Istirahat'][$i % 4],
                    'type' => ['annual', 'sick', 'personal', 'annual'][$i % 4],
                    'status' => $status,
                ]);
            }
        }
        $this->command->info('✅ Cuti: ' . Leave::count() . ' record dibuat');

        // --- PAYROLL (3 bulan terakhir) ---
        $allowances = Allowance::where('is_active', true)->get();
        $deductions = Deduction::where('is_active', true)->get();

        $allowanceTotal = $allowances->sum('amount');
        $deductionTotal = $deductions->sum('amount');

        for ($i = 0; $i < 3; $i++) {
            $month = now()->subMonths($i)->month;
            $year = now()->subMonths($i)->year;

            // Skip if payroll already exists for this period
            $existingCount = Payroll::where('month', $month)->where('year', $year)->count();
            if ($existingCount > 0) {
                continue;
            }

            foreach ($employees as $emp) {
                $netSalary = $emp->base_salary + $allowanceTotal - $deductionTotal;
                Payroll::create([
                    'payroll_number' => 'PAY-' . strtoupper(substr(md5(uniqid()), 0, 8)),
                    'employee_id' => $emp->id,
                    'department_id' => $emp->department_id,
                    'position_id' => $emp->position_id,
                    'month' => $month,
                    'year' => $year,
                    'base_salary' => $emp->base_salary,
                    'allowance_total' => $allowanceTotal,
                    'bonus_total' => 0,
                    'deduction_total' => $deductionTotal,
                    'tax' => 0,
                    'bpjs' => 0,
                    'net_salary' => $netSalary,
                    'status' => $i === 0 ? 'draft' : 'paid',
                    'payment_date' => $i === 0 ? null : now()->subMonths($i)->toDateString(),
                    'created_by' => 1,
                    'updated_by' => 1,
                ]);
            }
        }
        $this->command->info('✅ Payroll: ' . Payroll::count() . ' record dibuat');
    }
}
