<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;
use App\Models\Department;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $hrd = Department::where('name', 'HRD')->first();
        $it = Department::where('name', 'IT')->first();
        $finance = Department::where('name', 'Finance')->first();
        $marketing = Department::where('name', 'Marketing')->first();
        $operasional = Department::where('name', 'Operasional')->first();

        Position::create(['department_id' => $hrd->id, 'name' => 'Direktur HRD', 'base_salary' => 25000000, 'allowance' => 5000000]);
        Position::create(['department_id' => $it->id, 'name' => 'Direktur IT', 'base_salary' => 25000000, 'allowance' => 5000000]);
        Position::create(['department_id' => $finance->id, 'name' => 'Kepala Finance', 'base_salary' => 20000000, 'allowance' => 3000000]);
        Position::create(['department_id' => $marketing->id, 'name' => 'Kepala Marketing', 'base_salary' => 20000000, 'allowance' => 3000000]);
        Position::create(['department_id' => $operasional->id, 'name' => 'Kepala Operasional', 'base_salary' => 20000000, 'allowance' => 3000000]);
        Position::create(['department_id' => $hrd->id, 'name' => 'Manager HRD', 'base_salary' => 15000000, 'allowance' => 2000000]);
        Position::create(['department_id' => $it->id, 'name' => 'Manager IT', 'base_salary' => 15000000, 'allowance' => 2000000]);
        Position::create(['department_id' => $finance->id, 'name' => 'Manager Finance', 'base_salary' => 15000000, 'allowance' => 2000000]);
        Position::create(['department_id' => $hrd->id, 'name' => 'Staff HRD', 'base_salary' => 7000000, 'allowance' => 500000]);
        Position::create(['department_id' => $it->id, 'name' => 'Staff IT', 'base_salary' => 7000000, 'allowance' => 500000]);
        Position::create(['department_id' => $finance->id, 'name' => 'Staff Finance', 'base_salary' => 7000000, 'allowance' => 500000]);
        Position::create(['department_id' => $marketing->id, 'name' => 'Staff Marketing', 'base_salary' => 6000000, 'allowance' => 500000]);
        Position::create(['department_id' => $operasional->id, 'name' => 'Staff Operasional', 'base_salary' => 6000000, 'allowance' => 500000]);
        Position::create(['department_id' => $hrd->id, 'name' => 'Admin', 'base_salary' => 5000000, 'allowance' => 300000]);
    }
}
