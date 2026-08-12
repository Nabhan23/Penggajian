<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Position;
use App\Models\Allowance;
use App\Models\Deduction;
use App\Models\Employee;
use App\Models\Attendance;
use App\Models\Leave;
use App\Models\Payroll;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CRUDRedirectTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $hrd;
    private User $employeeUser;
    private Department $dept;
    private Position $pos;
    private Employee $emp;

    protected function setUp(): void
    {
        parent::setUp();

        $adminRole = Role::create(['name' => 'Admin', 'slug' => 'admin']);
        $hrdRole = Role::create(['name' => 'HRD', 'slug' => 'hrd']);
        $empRole = Role::create(['name' => 'Employee', 'slug' => 'employee']);

        $this->admin = User::factory()->create(['role_id' => $adminRole->id]);
        $this->hrd = User::factory()->create(['role_id' => $hrdRole->id]);
        $this->employeeUser = User::factory()->create(['role_id' => $empRole->id]);

        $this->dept = Department::create(['name' => 'Engineering', 'description' => 'Engineering dept']);
        $this->pos = Position::create([
            'department_id' => $this->dept->id,
            'name' => 'Staff',
            'base_salary' => 5000000,
        ]);
        $this->emp = Employee::create([
            'user_id' => $this->admin->id,
            'nik' => 'ADM001',
            'full_name' => 'Admin Employee',
            'gender' => 'male',
            'hire_date' => '2024-01-01',
            'department_id' => $this->dept->id,
            'position_id' => $this->pos->id,
            'base_salary' => 10000000,
            'status' => 'active',
        ]);
        Employee::create([
            'user_id' => $this->employeeUser->id,
            'nik' => 'EMP001',
            'full_name' => 'Regular Employee',
            'gender' => 'female',
            'hire_date' => '2024-06-01',
            'department_id' => $this->dept->id,
            'position_id' => $this->pos->id,
            'base_salary' => 5000000,
            'status' => 'active',
        ]);
    }

    // ==================== PAGE ACCESS ====================

    /** @test */
    public function admin_can_access_all_pages()
    {
        $this->actingAs($this->admin);
        $routes = [
            'admin.dashboard', 'admin.departments.index', 'admin.departments.create',
            'admin.positions.index', 'admin.positions.create',
            'admin.allowances.index', 'admin.allowances.create',
            'admin.deductions.index', 'admin.deductions.create',
            'admin.employees.index', 'admin.employees.create',
            'admin.attendances.index', 'admin.attendances.create',
            'admin.leaves.index', 'admin.leaves.create',
            'admin.payrolls.index', 'admin.payrolls.create',
            'admin.salary-slips.index',
            'admin.reports.index', 'admin.reports.employee', 'admin.reports.attendance', 'admin.reports.payroll',
        ];
        foreach ($routes as $r) {
            $this->get(route($r))->assertStatus(200);
        }
    }

    /** @test */
    public function hrd_can_access_all_pages()
    {
        $this->actingAs($this->hrd);
        $routes = [
            'hrd.dashboard', 'hrd.departments.index', 'hrd.departments.create',
            'hrd.positions.index', 'hrd.positions.create',
            'hrd.employees.index', 'hrd.employees.create',
            'hrd.attendances.index', 'hrd.attendances.create',
            'hrd.leaves.index', 'hrd.leaves.create',
            'hrd.payrolls.index',
            'hrd.salary-slips.index',
            'hrd.reports.index', 'hrd.reports.employee', 'hrd.reports.attendance',
        ];
        foreach ($routes as $r) {
            $this->get(route($r))->assertStatus(200);
        }
    }

    /** @test */
    public function employee_can_access_own_pages()
    {
        $this->actingAs($this->employeeUser);
        $routes = [
            'employee.dashboard', 'employee.attendances.index',
            'employee.leaves.index', 'employee.salary-slips.index',
        ];
        foreach ($routes as $r) {
            $this->get(route($r))->assertStatus(200);
        }
    }

    /** @test */
    public function employee_blocked_from_admin_get_routes()
    {
        $this->actingAs($this->employeeUser);
        $adminRoutes = [
            'admin.departments.index', 'admin.positions.index',
            'admin.employees.index', 'admin.allowances.index',
            'admin.deductions.index', 'admin.payrolls.index', 'admin.reports.index',
        ];
        foreach ($adminRoutes as $r) {
            $this->get(route($r))->assertStatus(403);
        }
    }

    /** @test */
    public function employee_blocked_from_admin_post_routes()
    {
        $this->actingAs($this->employeeUser);
        $this->post(route('admin.departments.store', ['name' => 'x', 'description' => '']))->assertStatus(403);
        $this->post(route('admin.positions.store', ['department_id' => 1, 'name' => 'x', 'base_salary' => 100]))->assertStatus(403);
        $this->post(route('admin.allowances.store', ['name' => 'x', 'amount' => 100, 'is_active' => true]))->assertStatus(403);
        $this->post(route('admin.deductions.store', ['name' => 'x', 'amount' => 100, 'is_active' => true]))->assertStatus(403);
    }

    // ==================== CRUD OPERATIONS ====================

    /** @test */
    public function department_create_edit_delete_via_http()
    {
        $this->actingAs($this->admin);

        // CREATE
        $res = $this->post(route('admin.departments.store'), [
            'name' => 'Finance Department',
            'description' => 'Finance team',
        ]);
        $res->assertRedirect(route('admin.departments.index'));
        $res->assertSessionHas('success');
        $this->assertDatabaseHas('departments', ['name' => 'Finance Department']);
        $dept = Department::where('name', 'Finance Department')->first();

        // EDIT page loads
        $this->get(route('admin.departments.edit', $dept))->assertStatus(200);

        // UPDATE
        $res = $this->put(route('admin.departments.update', $dept), [
            'name' => 'Finance Dept Updated',
            'description' => 'Updated',
        ]);
        $res->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseHas('departments', ['name' => 'Finance Dept Updated']);

        // DELETE
        $res = $this->delete(route('admin.departments.destroy', $dept));
        $res->assertRedirect(route('admin.departments.index'));
        $this->assertDatabaseMissing('departments', ['id' => $dept->id]);
    }

    /** @test */
    public function position_create_edit_delete_via_http()
    {
        $this->actingAs($this->admin);

        $res = $this->post(route('admin.positions.store'), [
            'department_id' => $this->dept->id,
            'name' => 'Senior Developer',
            'base_salary' => 10000000,
        ]);
        $res->assertRedirect(route('admin.positions.index'));
        $this->assertDatabaseHas('positions', ['name' => 'Senior Developer']);
        $pos = Position::where('name', 'Senior Developer')->first();

        $this->get(route('admin.positions.edit', $pos))->assertStatus(200);

        $res = $this->put(route('admin.positions.update', $pos), [
            'department_id' => $this->dept->id,
            'name' => 'Lead Developer',
            'base_salary' => 15000000,
        ]);
        $res->assertRedirect(route('admin.positions.index'));
        $this->assertDatabaseHas('positions', ['name' => 'Lead Developer']);

        $res = $this->delete(route('admin.positions.destroy', $pos));
        $res->assertRedirect(route('admin.positions.index'));
        $this->assertDatabaseMissing('positions', ['id' => $pos->id]);
    }

    /** @test */
    public function allowance_create_edit_delete_via_http()
    {
        $this->actingAs($this->admin);

        $res = $this->post(route('admin.allowances.store'), [
            'name' => 'Transport Allowance',
            'amount' => 500000,
            'is_active' => true,
        ]);
        $res->assertRedirect(route('admin.allowances.index'));
        $al = Allowance::where('name', 'Transport Allowance')->first();

        $this->get(route('admin.allowances.edit', $al))->assertStatus(200);

        $res = $this->put(route('admin.allowances.update', $al), [
            'name' => 'Transport Updated',
            'amount' => 750000,
            'is_active' => true,
        ]);
        $res->assertRedirect(route('admin.allowances.index'));

        $res = $this->delete(route('admin.allowances.destroy', $al));
        $res->assertRedirect(route('admin.allowances.index'));
        $this->assertDatabaseMissing('allowances', ['id' => $al->id]);
    }

    /** @test */
    public function deduction_create_edit_delete_via_http()
    {
        $this->actingAs($this->admin);

        $res = $this->post(route('admin.deductions.store'), [
            'name' => 'BPJS Kesehatan',
            'amount' => 150000,
            'is_active' => true,
        ]);
        $res->assertRedirect(route('admin.deductions.index'));
        $ded = Deduction::where('name', 'BPJS Kesehatan')->first();

        $this->get(route('admin.deductions.edit', $ded))->assertStatus(200);

        $res = $this->put(route('admin.deductions.update', $ded), [
            'name' => 'BPJS Updated',
            'amount' => 200000,
            'is_active' => true,
        ]);
        $res->assertRedirect(route('admin.deductions.index'));

        $res = $this->delete(route('admin.deductions.destroy', $ded));
        $res->assertRedirect(route('admin.deductions.index'));
        $this->assertDatabaseMissing('deductions', ['id' => $ded->id]);
    }

    /** @test */
    public function employee_create_via_http()
    {
        $this->actingAs($this->admin);

        $res = $this->post(route('admin.employees.store'), [
            'nik' => 'EMP002',
            'full_name' => 'John Doe',
            'gender' => 'male',
            'hire_date' => '2024-01-01',
            'department_id' => $this->dept->id,
            'position_id' => $this->pos->id,
            'base_salary' => 7000000,
            'status' => 'active',
        ]);
        $res->assertRedirect(route('admin.employees.index'));
        $res->assertSessionHas('success');
        $this->assertDatabaseHas('employees', ['nik' => 'EMP002']);
    }

    /** @test */
    public function attendance_create_edit_delete_via_http()
    {
        $this->actingAs($this->admin);

        $res = $this->post(route('admin.attendances.store'), [
            'employee_id' => $this->emp->id,
            'date' => now()->toDateString(),
            'status' => 'present',
            'check_in' => '08:00',
            'check_out' => '17:00',
        ]);
        $res->assertRedirect(route('admin.attendances.index'));
        $att = Attendance::where('employee_id', $this->emp->id)->first();

        $this->get(route('admin.attendances.edit', $att))->assertStatus(200);

        $res = $this->put(route('admin.attendances.update', $att), [
            'employee_id' => $this->emp->id,
            'date' => now()->toDateString(),
            'status' => 'sick',
            'check_in' => '09:00',
            'check_out' => '16:00',
        ]);
        $res->assertRedirect(route('admin.attendances.index'));

        $res = $this->delete(route('admin.attendances.destroy', $att));
        $res->assertRedirect(route('admin.attendances.index'));
        $this->assertDatabaseMissing('attendances', ['id' => $att->id]);
    }

    /** @test */
    public function leave_create_approve_reject_via_http()
    {
        $this->actingAs($this->admin);

        // CREATE
        $res = $this->post(route('admin.leaves.store'), [
            'employee_id' => $this->emp->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'reason' => 'Annual leave',
            'type' => 'annual',
            'status' => 'pending',
        ]);
        $res->assertRedirect(route('admin.leaves.index'));
        $leave = Leave::where('employee_id', $this->emp->id)->first();

        // APPROVE
        $res = $this->post(route('admin.leaves.approve', $leave));
        $res->assertSessionHas('success');
        $this->assertDatabaseHas('leaves', ['id' => $leave->id, 'status' => 'approved']);

        // REJECT
        $leave2 = Leave::create([
            'employee_id' => $this->emp->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'reason' => 'Personal leave',
            'type' => 'personal',
            'status' => 'pending',
        ]);
        $res = $this->post(route('admin.leaves.reject', $leave2), [
            'rejection_reason' => 'Not enough staff',
        ]);
        $res->assertSessionHas('success');
        $this->assertDatabaseHas('leaves', ['id' => $leave2->id, 'status' => 'rejected']);
    }

    /** @test */
    public function payroll_generate_and_mark_paid()
    {
        $this->actingAs($this->admin);

        // GENERATE
        $res = $this->post(route('admin.payrolls.generate'), [
            'month' => now()->month,
            'year' => now()->year,
        ]);
        $res->assertSessionHas('success');

        $payroll = Payroll::where('employee_id', $this->emp->id)->first();
        $this->assertNotNull($payroll);
        $this->assertEquals('draft', $payroll->status);

        // MARK PAID
        $res = $this->post(route('admin.payrolls.mark-paid', $payroll));
        $res->assertSessionHas('success');
        $this->assertDatabaseHas('payrolls', ['id' => $payroll->id, 'status' => 'paid']);

        // REGENERATE (controller overwrites existing data with success)
        $res = $this->post(route('admin.payrolls.generate'), [
            'month' => now()->month,
            'year' => now()->year,
        ]);
        $res->assertSessionHas('success');
    }

    /** @test */
    public function hrd_crud_redirects_work()
    {
        $this->actingAs($this->hrd);

        // HRD creates department
        $res = $this->post(route('hrd.departments.store'), [
            'name' => 'HR Dept',
            'description' => 'HRD',
        ]);
        $res->assertRedirect(route('hrd.departments.index'));
        $hrdDept = Department::where('name', 'HR Dept')->first();

        // HRD creates position
        $res = $this->post(route('hrd.positions.store'), [
            'department_id' => $hrdDept->id,
            'name' => 'HR Specialist',
            'base_salary' => 8000000,
        ]);
        $res->assertRedirect(route('hrd.positions.index'));
        $hrdPos = Position::where('name', 'HR Specialist')->first();

        // HRD creates employee
        $res = $this->post(route('hrd.employees.store'), [
            'nik' => 'HRDEMP002',
            'full_name' => 'HRD Staff',
            'gender' => 'female',
            'hire_date' => '2024-06-01',
            'department_id' => $hrdDept->id,
            'position_id' => $hrdPos->id,
            'base_salary' => 9000000,
            'status' => 'active',
        ]);
        $res->assertRedirect(route('hrd.employees.index'));
        $hrdEmp = Employee::where('nik', 'HRDEMP002')->first();

        // HRD creates leave for employee
        $res = $this->post(route('hrd.leaves.store'), [
            'employee_id' => $hrdEmp->id,
            'start_date' => now()->addWeek()->toDateString(),
            'end_date' => now()->addWeek()->addDays(2)->toDateString(),
            'reason' => 'HRD Leave',
            'type' => 'personal',
            'status' => 'pending',
        ]);
        $res->assertRedirect(route('hrd.leaves.index'));
    }

    /** @test */
    public function employee_self_service_works()
    {
        $this->actingAs($this->employeeUser);

        // Employee creates leave
        $res = $this->post(route('employee.leaves.store'), [
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'reason' => 'Personal day off',
            'type' => 'personal',
            'status' => 'pending',
        ]);
        $res->assertRedirect(route('employee.leaves.index'));

        // Employee check-in
        $res = $this->post(route('employee.attendances.check-in'));
        $res->assertSessionHas('success');

        // Employee check-out
        $res = $this->post(route('employee.attendances.check-out'));
        $res->assertSessionHas('success');
    }
}
