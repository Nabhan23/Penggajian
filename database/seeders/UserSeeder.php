<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Models\Role;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $hrdRole = Role::where('slug', 'hrd')->first();
        $employeeRole = Role::where('slug', 'employee')->first();

        $admin = User::create([
            'name' => 'Super Admin',
            'email' => 'admin@payroll.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        $hrd = User::create([
            'name' => 'HRD Manager',
            'email' => 'hrd@payroll.com',
            'password' => Hash::make('password'),
            'role_id' => $hrdRole->id,
        ]);

        $emp1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@payroll.com',
            'password' => Hash::make('password'),
            'role_id' => $employeeRole->id,
        ]);

        $emp2 = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@payroll.com',
            'password' => Hash::make('password'),
            'role_id' => $employeeRole->id,
        ]);

        $dept = Department::inRandomOrder()->first();
        $pos = Position::inRandomOrder()->first();

        Employee::create([
            'user_id' => $admin->id,
            'nik' => 'EMP001',
            'full_name' => 'Super Admin',
            'gender' => 'male',
            'birth_place' => 'Jakarta',
            'birth_date' => '1985-01-01',
            'address' => 'Jl. Admin No.1',
            'phone' => '081234567890',
            'email' => 'admin@payroll.com',
            'hire_date' => '2020-01-01',
            'status' => 'active',
            'department_id' => $dept?->id,
            'position_id' => $pos?->id,
            'base_salary' => 10000000,
        ]);

        Employee::create([
            'user_id' => $hrd->id,
            'nik' => 'EMP002',
            'full_name' => 'HRD Manager',
            'gender' => 'female',
            'birth_place' => 'Bandung',
            'birth_date' => '1990-05-15',
            'address' => 'Jl. HRD No.2',
            'phone' => '081234567891',
            'email' => 'hrd@payroll.com',
            'hire_date' => '2021-01-01',
            'status' => 'active',
            'department_id' => $dept?->id,
            'position_id' => $pos?->id,
            'base_salary' => 8000000,
        ]);

        Employee::create([
            'user_id' => $emp1->id,
            'nik' => 'EMP003',
            'full_name' => 'Budi Santoso',
            'gender' => 'male',
            'birth_place' => 'Surabaya',
            'birth_date' => '1995-03-20',
            'address' => 'Jl. Karyawan No.3',
            'phone' => '081234567892',
            'email' => 'budi@payroll.com',
            'hire_date' => '2022-01-01',
            'status' => 'active',
            'department_id' => $dept?->id,
            'position_id' => $pos?->id,
            'base_salary' => 5000000,
        ]);

        Employee::create([
            'user_id' => $emp2->id,
            'nik' => 'EMP004',
            'full_name' => 'Siti Aminah',
            'gender' => 'female',
            'birth_place' => 'Yogyakarta',
            'birth_date' => '1998-07-10',
            'address' => 'Jl. Karyawan No.4',
            'phone' => '081234567893',
            'email' => 'siti@payroll.com',
            'hire_date' => '2023-01-01',
            'status' => 'active',
            'department_id' => $dept?->id,
            'position_id' => $pos?->id,
            'base_salary' => 5000000,
        ]);
    }
}
