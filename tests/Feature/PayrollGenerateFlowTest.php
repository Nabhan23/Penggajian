<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Role;
use App\Models\Department;
use App\Models\Position;
use App\Models\Employee;
use App\Models\Payroll;
use App\Models\Allowance;
use App\Models\Deduction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PayrollGenerateFlowTest extends TestCase
{
    use RefreshDatabase;

    private const MONTH = 7; // July
    private const YEAR = 2026;

    private User $admin;
    private User $hrd;
    private User $employee;
    private Employee $employeeRecord;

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

        // Buat employees
        Employee::create(['user_id' => $this->admin->id, 'nik' => 'EMP0001', 'full_name' => 'Super Admin', 'hire_date' => '2024-01-01', 'department_id' => $dept->id, 'position_id' => $pos->id, 'base_salary' => 10000000, 'status' => 'active']);
        $this->employeeRecord = Employee::create(['user_id' => $this->employee->id, 'nik' => 'EMP0002', 'full_name' => 'Ahmad Nabhan', 'hire_date' => '2024-06-01', 'department_id' => $dept->id, 'position_id' => $pos->id, 'base_salary' => 5000000, 'status' => 'active']);

        // Buat allowance & deduction
        Allowance::create(['name' => 'Transport', 'amount' => 500000, 'is_active' => true]);
        Deduction::create(['name' => 'BPJS', 'amount' => 200000, 'is_active' => true]);
    }

    /** @test */
    public function admin_can_generate_payroll()
    {
        $this->actingAs($this->admin);

        // Generate payroll
        $response = $this->post(route('admin.payrolls.generate'), [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]);
        $response->assertSessionHas('success');

        // Verifikasi payroll dibuat untuk semua active employees
        $payrolls = Payroll::where('month', self::MONTH)->where('year', self::YEAR)->get();
        $this->assertCount(2, $payrolls); // Admin + Ahmad Nabhan

        // Verifikasi kalkulasi gaji
        $ahmadPayroll = $payrolls->where('employee_id', $this->employeeRecord->id)->first();
        $this->assertNotNull($ahmadPayroll);
        $this->assertEquals(5000000, $ahmadPayroll->base_salary);
        $this->assertEquals(500000, $ahmadPayroll->allowance_total);
        $this->assertEquals(200000, $ahmadPayroll->deduction_total);
        $this->assertEquals(5300000, $ahmadPayroll->net_salary); // 5jt + 500rb - 200rb
        $this->assertEquals('draft', $ahmadPayroll->status);
    }

    /** @test */
    public function admin_can_mark_payroll_as_paid()
    {
        $this->actingAs($this->admin);

        // Generate dulu
        $this->post(route('admin.payrolls.generate'), [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]);

        $payroll = Payroll::where('employee_id', $this->employeeRecord->id)->first();

        // Mark as paid
        $response = $this->post(route('admin.payrolls.mark-paid', $payroll));
        $response->assertSessionHas('success');

        // Verifikasi status & payment_date
        $payroll->refresh();
        $this->assertEquals('paid', $payroll->status);
        $this->assertEquals(now()->toDateString(), $payroll->payment_date);
    }

    /** @test */
    public function duplicate_payroll_generation_is_prevented()
    {
        $this->actingAs($this->admin);

        // Generate pertama
        $this->post(route('admin.payrolls.generate'), [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]);

        // Generate kedua (harus gagal)
        $response = $this->post(route('admin.payrolls.generate'), [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]);
        $response->assertSessionHas('error');
    }

    /** @test */
    public function hrd_can_see_generated_payroll()
    {
        $this->actingAs($this->admin);
        $this->post(route('admin.payrolls.generate'), [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]);

        // Login sebagai HRD
        $this->actingAs($this->hrd);

        $response = $this->get(route('hrd.payrolls.index', [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Nabhan');
        $response->assertSee('Super Admin');
        $response->assertSee('5.300.000'); // Net salary: 5jt + 500rb - 200rb = 5.300.000 (format Indonesia)
    }

    /** @test */
    public function employee_cannot_access_payroll_page()
    {
        $this->actingAs($this->employee);

        $response = $this->get(route('admin.payrolls.index'));
        $response->assertStatus(403);

        $response = $this->get(route('hrd.payrolls.index'));
        $response->assertStatus(403);
    }

    /** @test */
    public function admin_can_see_payroll_detail_page()
    {
        $this->actingAs($this->admin);

        // Generate
        $this->post(route('admin.payrolls.generate'), [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]);

        $payroll = Payroll::where('employee_id', $this->employeeRecord->id)->first();
        $this->assertNotNull($payroll);

        // Lihat detail payroll
        $response = $this->get(route('admin.payrolls.show', $payroll));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Nabhan');
        $response->assertSee('IT');
        $response->assertSee('Gaji Pokok');
        $response->assertSee('5.000.000'); // base_salary
    }

    /** @test */
    public function full_payroll_lifecycle()
    {
        $this->actingAs($this->admin);

        // 1. Generate
        $this->post(route('admin.payrolls.generate'), [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]);
        $this->assertEquals(2, Payroll::where('month', self::MONTH)->where('year', self::YEAR)->count());

        // 2. Verify status draft
        $payroll = Payroll::where('employee_id', $this->employeeRecord->id)->first();
        $this->assertEquals('draft', $payroll->status);

        // 3. Mark as paid
        $this->post(route('admin.payrolls.mark-paid', $payroll));

        // 4. Verify status paid
        $payroll->refresh();
        $this->assertEquals('paid', $payroll->status);
        $this->assertNotNull($payroll->payment_date);
        $this->assertNotNull($payroll->is_notified);
        // Not yet notified via email (SQLite returns 0 for boolean columns)
        $this->assertEquals(0, $payroll->is_notified);

        // 5. HRD can see the paid payroll
        $this->actingAs($this->hrd);
        $response = $this->get(route('hrd.payrolls.index', [
            'month' => self::MONTH,
            'year' => self::YEAR,
        ]));
        $response->assertStatus(200);
        $response->assertSee('Ahmad Nabhan');
        $response->assertSee('paid');
    }
}
