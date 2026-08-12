<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeAttendanceTest extends TestCase
{
    use RefreshDatabase;

    private User $employee;
    private User $hrd;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $hrdRole = Role::create(['name' => 'HRD', 'slug' => 'hrd']);
        $empRole = Role::create(['name' => 'Karyawan', 'slug' => 'employee']);

        $this->admin = User::factory()->create(['name' => 'Super Admin', 'email' => 'admin@test.com', 'role_id' => $adminRole->id]);
        $this->hrd = User::factory()->create(['name' => 'HRD Manager', 'email' => 'hrd@test.com', 'role_id' => $hrdRole->id]);
        $this->employee = User::factory()->create(['name' => 'Ahmad Nabhan', 'email' => 'ahmad@test.com', 'role_id' => $empRole->id]);

        $dept = Department::create(['name' => 'IT', 'description' => 'IT Department']);
        $pos = Position::create(['department_id' => $dept->id, 'name' => 'Staff', 'base_salary' => 5000000]);

        Employee::create(['user_id' => $this->admin->id, 'nik' => 'EMP0001', 'full_name' => 'Super Admin', 'hire_date' => '2024-01-01', 'department_id' => $dept->id, 'position_id' => $pos->id, 'base_salary' => 10000000, 'status' => 'active']);
        Employee::create(['user_id' => $this->hrd->id, 'nik' => 'EMP0002', 'full_name' => 'HRD Manager', 'hire_date' => '2024-01-01', 'department_id' => $dept->id, 'position_id' => $pos->id, 'base_salary' => 8000000, 'status' => 'active']);
        Employee::create(['user_id' => $this->employee->id, 'nik' => 'EMP0003', 'full_name' => 'Ahmad Nabhan', 'email' => 'ahmad@test.com', 'hire_date' => '2024-06-01', 'department_id' => $dept->id, 'position_id' => $pos->id, 'base_salary' => 5000000, 'status' => 'active']);
    }

    /** @test */
    public function employee_can_check_in()
    {
        $this->actingAs($this->employee);

        // Check-in
        $response = $this->post(route('employee.attendances.check-in'));
        $response->assertSessionHas('success');

        // Verifikasi attendance record dibuat
        $this->assertDatabaseHas('attendances', [
            'employee_id' => $this->employee->employee->id,
            'date' => now()->toDateString(),
            'check_in' => now()->format('H:i'),
        ]);
    }

    /** @test */
    public function employee_can_check_out_after_check_in()
    {
        $this->actingAs($this->employee);

        // Check-in dulu
        $this->post(route('employee.attendances.check-in'));

        // Check-out
        $response = $this->post(route('employee.attendances.check-out'));
        $response->assertSessionHas('success');

        // Verifikasi check_out terisi
        $attendance = Attendance::where('employee_id', $this->employee->employee->id)
            ->whereDate('date', now())
            ->first();
        $this->assertNotNull($attendance);
        $this->assertNotNull($attendance->check_out);
    }

    /** @test */
    public function employee_can_see_own_attendance_page()
    {
        $this->actingAs($this->employee);

        // Buat beberapa attendance records
        Attendance::create([
            'employee_id' => $this->employee->employee->id,
            'date' => now()->toDateString(),
            'status' => 'present',
            'check_in' => '08:00',
            'check_out' => '17:00',
        ]);
        Attendance::create([
            'employee_id' => $this->employee->employee->id,
            'date' => now()->subDay()->toDateString(),
            'status' => 'present',
            'check_in' => '08:15',
            'check_out' => '17:10',
        ]);

        // Akses halaman absensi saya
        $response = $this->get(route('employee.attendances.index'));
        $response->assertStatus(200);
        $response->assertSee(now()->format('Y-m-d'));
        $response->assertSee('present');
    }

    /** @test */
    public function hrd_can_see_employee_attendance()
    {
        $this->actingAs($this->employee);

        // Employee check-in
        $this->post(route('employee.attendances.check-in'));

        // Login sebagai HRD
        $this->actingAs($this->hrd);

        // HRD buka halaman absensi
        $response = $this->get(route('hrd.attendances.index'));
        $response->assertStatus(200);

        // HRD bisa lihat data absensi Ahmad Nabhan
        $response->assertSee('Ahmad Nabhan');
    }

    /** @test */
    public function admin_can_see_employee_attendance()
    {
        $this->actingAs($this->employee);

        // Employee check-in
        $this->post(route('employee.attendances.check-in'));

        // Login sebagai Admin
        $this->actingAs($this->admin);

        // Admin buka halaman absensi
        $response = $this->get(route('admin.attendances.index'));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Nabhan');
    }

    /** @test */
    public function double_check_in_does_not_duplicate()
    {
        $this->actingAs($this->employee);

        // Check-in pertama
        $this->post(route('employee.attendances.check-in'));
        $count1 = Attendance::where('employee_id', $this->employee->employee->id)
            ->whereDate('date', now())
            ->count();
        $this->assertEquals(1, $count1);

        // Check-in kedua (tidak boleh duplikat)
        $this->post(route('employee.attendances.check-in'));
        $count2 = Attendance::where('employee_id', $this->employee->employee->id)
            ->whereDate('date', now())
            ->count();
        $this->assertEquals(1, $count2);
    }
}
