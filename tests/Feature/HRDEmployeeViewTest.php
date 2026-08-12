<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HRDEmployeeViewTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function hrd_can_see_all_employees_in_list()
    {
        // Buat roles
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $hrdRole = Role::create(['name' => 'HRD', 'slug' => 'hrd']);
        $empRole = Role::create(['name' => 'Karyawan', 'slug' => 'employee']);

        // Buat users
        $admin = User::factory()->create(['name' => 'Super Admin', 'email' => 'admin@test.com', 'role_id' => $adminRole->id]);
        $hrd = User::factory()->create(['name' => 'HRD Manager', 'email' => 'hrd@test.com', 'role_id' => $hrdRole->id]);
        $employee = User::factory()->create(['name' => 'Ahmad Nabhan', 'email' => 'ahmad@test.com', 'role_id' => $empRole->id]);

        // Buat departemen & jabatan
        $dept = Department::create(['name' => 'IT', 'description' => 'IT Dept']);
        $pos = Position::create(['department_id' => $dept->id, 'name' => 'Staff', 'base_salary' => 5000000]);

        // Buat Employee records (seperti setelah backfill)
        Employee::create([
            'user_id' => $admin->id,
            'nik' => 'EMP0001',
            'full_name' => 'Super Admin',
            'email' => 'admin@test.com',
            'hire_date' => '2024-01-01',
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'base_salary' => 10000000,
            'status' => 'active',
        ]);

        Employee::create([
            'user_id' => $hrd->id,
            'nik' => 'EMP0002',
            'full_name' => 'HRD Manager',
            'email' => 'hrd@test.com',
            'hire_date' => '2024-01-01',
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'base_salary' => 8000000,
            'status' => 'active',
        ]);

        Employee::create([
            'user_id' => $employee->id,
            'nik' => 'EMP0003',
            'full_name' => 'Ahmad Nabhan',
            'email' => 'ahmad@test.com',
            'hire_date' => '2024-06-01',
            'department_id' => $dept->id,
            'position_id' => $pos->id,
            'base_salary' => 5000000,
            'status' => 'active',
        ]);

        // Login sebagai HRD
        $this->actingAs($hrd);

        // Akses halaman data karyawan (HRD)
        $response = $this->get(route('hrd.employees.index'));

        // Cek halaman bisa diakses
        $response->assertStatus(200);

        // VERIFIKASI: Semua employee muncul di halaman
        $response->assertSee('Super Admin');
        $response->assertSee('HRD Manager');
        $response->assertSee('Ahmad Nabhan');
        $response->assertSee('EMP0001');
        $response->assertSee('EMP0002');
        $response->assertSee('EMP0003');
    }

    /** @test */
    public function admin_also_see_all_employees()
    {
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $empRole = Role::create(['name' => 'Karyawan', 'slug' => 'employee']);

        $admin = User::factory()->create(['name' => 'Admin', 'email' => 'admin@test.com', 'role_id' => $adminRole->id]);
        $employee = User::factory()->create(['name' => 'Budi Santoso', 'email' => 'budi@test.com', 'role_id' => $empRole->id]);

        $dept = Department::create(['name' => 'IT', 'description' => 'IT']);
        $pos = Position::create(['department_id' => $dept->id, 'name' => 'Staff', 'base_salary' => 5000000]);

        Employee::create(['user_id' => $admin->id, 'nik' => 'A001', 'full_name' => 'Admin', 'hire_date' => '2024-01-01', 'status' => 'active', 'base_salary' => 10000000]);
        Employee::create(['user_id' => $employee->id, 'nik' => 'E001', 'full_name' => 'Budi Santoso', 'hire_date' => '2024-06-01', 'status' => 'active', 'base_salary' => 5000000]);

        $this->actingAs($admin);
        $response = $this->get(route('admin.employees.index'));

        $response->assertStatus(200);
        $response->assertSee('Admin');
        $response->assertSee('Budi Santoso');
        $response->assertSee('A001');
        $response->assertSee('E001');
    }

    /** @test */
    public function employee_cannot_see_employee_list()
    {
        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $empRole = Role::create(['name' => 'Karyawan', 'slug' => 'employee']);

        $admin = User::factory()->create(['name' => 'Admin', 'role_id' => $adminRole->id]);
        $employee = User::factory()->create(['name' => 'Karyawan', 'role_id' => $empRole->id]);

        $dept = Department::create(['name' => 'IT', 'description' => 'IT']);
        $pos = Position::create(['department_id' => $dept->id, 'name' => 'Staff', 'base_salary' => 5000000]);

        Employee::create(['user_id' => $admin->id, 'nik' => 'A001', 'full_name' => 'Admin', 'hire_date' => '2024-01-01', 'department_id' => $dept->id, 'position_id' => $pos->id, 'status' => 'active', 'base_salary' => 10000000]);
        Employee::create(['user_id' => $employee->id, 'nik' => 'E001', 'full_name' => 'Karyawan', 'hire_date' => '2024-06-01', 'department_id' => $dept->id, 'position_id' => $pos->id, 'status' => 'active', 'base_salary' => 5000000]);

        // Karyawan coba akses halaman admin -> harus ditolak
        $this->actingAs($employee);
        $response = $this->get(route('admin.employees.index'));
        $response->assertStatus(403);

        // Karyawan coba akses halaman HRD -> harus ditolak
        $response = $this->get(route('hrd.employees.index'));
        $response->assertStatus(403);
    }
}
