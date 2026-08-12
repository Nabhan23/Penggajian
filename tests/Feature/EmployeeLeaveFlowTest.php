<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use App\Models\Leave;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeLeaveFlowTest extends TestCase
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
        Employee::create(['user_id' => $this->employee->id, 'nik' => 'EMP0003', 'full_name' => 'Ahmad Nabhan', 'hire_date' => '2024-06-01', 'department_id' => $dept->id, 'position_id' => $pos->id, 'base_salary' => 5000000, 'status' => 'active']);
    }

    /** @test */
    public function employee_can_submit_leave()
    {
        $this->actingAs($this->employee);

        // Submit pengajuan cuti
        $response = $this->post(route('employee.leaves.store'), [
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'reason' => 'Cuti tahunan keluarga',
            'type' => 'annual',
            'status' => 'pending',
        ]);

        $response->assertRedirect(route('employee.leaves.index'));
        $response->assertSessionHas('success');

        // Verifikasi data cuti tersimpan
        $this->assertDatabaseHas('leaves', [
            'employee_id' => $this->employee->employee->id,
            'reason' => 'Cuti tahunan keluarga',
            'status' => 'pending',
        ]);
    }

    /** @test */
    public function employee_can_see_own_leaves()
    {
        $this->actingAs($this->employee);

        // Buat data cuti
        Leave::create([
            'employee_id' => $this->employee->employee->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Cuti sakit',
            'type' => 'sick',
            'status' => 'pending',
        ]);

        // Akses halaman cuti saya
        $response = $this->get(route('employee.leaves.index'));
        $response->assertStatus(200);
        $response->assertSee('Cuti sakit');
        $response->assertSee('pending');
    }

    /** @test */
    public function hrd_can_see_and_approve_leave()
    {
        // Employee buat cuti
        $leave = Leave::create([
            'employee_id' => $this->employee->employee->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Cuti tahunan',
            'type' => 'annual',
            'status' => 'pending',
        ]);

        // Login sebagai HRD
        $this->actingAs($this->hrd);

        // HRD lihat daftar cuti
        $response = $this->get(route('hrd.leaves.index'));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Nabhan');
        $response->assertSee('Cuti tahunan');

        // HRD approve cuti
        $response = $this->post(route('hrd.leaves.approve', $leave));
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('leaves', ['id' => $leave->id, 'status' => 'approved']);
    }

    /** @test */
    public function admin_can_see_and_reject_leave()
    {
        // Employee buat cuti
        $leave = Leave::create([
            'employee_id' => $this->employee->employee->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Cuti mendadak',
            'type' => 'personal',
            'status' => 'pending',
        ]);

        // Login sebagai Admin
        $this->actingAs($this->admin);

        // Admin lihat daftar cuti
        $response = $this->get(route('admin.leaves.index'));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Nabhan');
        $response->assertSee('Cuti mendadak');

        // Admin reject cuti dengan alasan
        $response = $this->post(route('admin.leaves.reject', $leave), [
            'rejection_reason' => 'Kurangnya staf di departemen',
        ]);
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('leaves', [
            'id' => $leave->id,
            'status' => 'rejected',
            'rejection_reason' => 'Kurangnya staf di departemen',
        ]);
    }

    /** @test */
    public function full_leave_workflow()
    {
        // 1. Employee submit leave
        $this->actingAs($this->employee);
        $this->post(route('employee.leaves.store'), [
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'reason' => 'Cuti keluarga',
            'type' => 'annual',
            'status' => 'pending',
        ]);

        $leave = Leave::where('employee_id', $this->employee->employee->id)->first();
        $this->assertEquals('pending', $leave->status);

        // 2. HRD approve
        $this->actingAs($this->hrd);
        $this->post(route('hrd.leaves.approve', $leave));
        $leave->refresh();
        $this->assertEquals('approved', $leave->status);

        // 3. Employee lihat status cuti sudah approved
        $this->actingAs($this->employee);
        $response = $this->get(route('employee.leaves.index'));
        $response->assertStatus(200);
        $response->assertSee('Disetujui');
        $response->assertSee('Cuti keluarga');
    }

    /** @test */
    public function employee_cannot_approve_own_leave()
    {
        $this->actingAs($this->employee);

        $leave = Leave::create([
            'employee_id' => $this->employee->employee->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Cuti',
            'type' => 'annual',
            'status' => 'pending',
        ]);

        // Employee coba akses approve route (admin route) -> 403
        $response = $this->post(route('admin.leaves.approve', $leave));
        $response->assertStatus(403);
    }
}
