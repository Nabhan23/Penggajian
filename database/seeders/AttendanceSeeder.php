<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();
        $startDate = Carbon::now()->startOfMonth();

        foreach ($employees as $employee) {
            for ($i = 0; $i < 20; $i++) {
                $date = $startDate->copy()->addDays($i);
                if ($date->isWeekend()) continue;

                $status = 'present';
                if (rand(1, 20) == 1) $status = 'sick';
                if (rand(1, 30) == 1) $status = 'permit';
                if (rand(1, 50) == 1) $status = 'absent';

                Attendance::create([
                    'employee_id' => $employee->id,
                    'date' => $date->toDateString(),
                    'check_in' => in_array($status, ['present', 'sick', 'permit']) ? '08:00' : null,
                    'check_out' => in_array($status, ['present']) ? '17:00' : null,
                    'status' => $status,
                    'notes' => $status == 'sick' ? 'Sakit' : ($status == 'permit' ? 'Izin' : null),
                    'location' => 'Kantor',
                ]);
            }
        }
    }
}
