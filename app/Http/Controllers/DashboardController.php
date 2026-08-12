<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\Attendance;
use App\Models\Payroll;
use App\Models\Allowance;
use App\Models\Deduction;
use App\Models\Leave;
use App\Models\SalarySlip;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $role = Auth::user()->role->slug;

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'hrd') {
            return redirect()->route('hrd.dashboard');
        }

        return redirect()->route('employee.dashboard');
    }

    public function admin()
    {
        // --- Stat Cards ---
        $totalEmployees = Employee::where('status', 'active')->count();
        $totalDepartments = Department::count();
        $totalAttendanceToday = Attendance::whereDate('date', now())->count();
        $totalPayrollThisMonth = Payroll::where('month', now()->month)
            ->where('year', now()->year)
            ->sum('net_salary');

        // --- Payroll Trend (last 6 months) ---
        $payrollTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $total = Payroll::where('month', $m->month)
                ->where('year', $m->year)
                ->sum('net_salary');
            $payrollTrend->push([
                'month' => $m->translatedFormat('M'),
                'total' => (int) $total,
            ]);
        }

        // --- Attendance Overview (today) ---
        $attendanceToday = Attendance::selectRaw('status, COUNT(*) as count')
            ->whereDate('date', now())
            ->groupBy('status')
            ->pluck('count', 'status');

        // --- Employee by Department ---
        $employeesByDept = Department::withCount(['employees' => function ($q) {
            $q->where('status', 'active');
        }])->get()->map(function ($d) {
            return ['label' => $d->name, 'count' => $d->employees_count];
        });

        // --- Monthly Attendance Trend (last 6 months) ---
        $attendanceTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $present = Attendance::whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'present')
                ->count();
            $absent = Attendance::whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'absent')
                ->count();
            $attendanceTrend->push([
                'month' => $m->translatedFormat('M'),
                'present' => $present,
                'absent' => $absent,
            ]);
        }

        // --- Employee Status Distribution ---
        $activeCount = Employee::where('status', 'active')->count();
        $inactiveCount = Employee::where('status', 'inactive')->count();
        $resignedCount = Employee::where('status', 'resigned')->count();

        // --- Recent Payrolls ---
        $recentPayrolls = Payroll::with(['employee', 'department', 'position'])
            ->latest()->take(5)->get();

        return view('dashboard.admin', compact(
            'totalEmployees', 'totalDepartments', 'totalAttendanceToday', 'totalPayrollThisMonth',
            'payrollTrend', 'attendanceToday', 'employeesByDept', 'attendanceTrend',
            'activeCount', 'inactiveCount', 'resignedCount', 'recentPayrolls'
        ));
    }

    public function hrd()
    {
        // --- Stat Cards ---
        $totalActiveEmployees = Employee::where('status', 'active')->count();
        $totalAllEmployees = Employee::count();
        $totalLeavePending = Leave::where('status', 'pending')->count();
        $totalAttendanceToday = Attendance::whereDate('date', now())->count();
        $newHiresThisMonth = Employee::whereMonth('hire_date', now()->month)
            ->whereYear('hire_date', now()->year)
            ->count();

        // --- Attendance Overview (today) ---
        $attendanceToday = Attendance::selectRaw('status, COUNT(*) as count')
            ->whereDate('date', now())
            ->groupBy('status')
            ->pluck('count', 'status');

        // --- Monthly Attendance Trend (last 6 months) ---
        $attendanceTrend = collect();
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $present = Attendance::whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'present')
                ->count();
            $sick = Attendance::whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'sick')
                ->count();
            $permit = Attendance::whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'permit')
                ->count();
            $absent = Attendance::whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'absent')
                ->count();
            $attendanceTrend->push([
                'month' => $m->translatedFormat('M'),
                'present' => $present,
                'sick' => $sick,
                'permit' => $permit,
                'absent' => $absent,
            ]);
        }

        // --- Leave by Status ---
        $leaveByStatus = Leave::selectRaw('status, COUNT(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // --- Employee by Department ---
        $employeesByDept = Department::withCount(['employees' => function ($q) {
            $q->where('status', 'active');
        }])->get()->map(function ($d) {
            return ['label' => $d->name, 'count' => $d->employees_count];
        });

        // --- Employee Status Distribution ---
        $activeCount = Employee::where('status', 'active')->count();
        $inactiveCount = Employee::where('status', 'inactive')->count();
        $resignedCount = Employee::where('status', 'resigned')->count();

        // --- Gender Distribution ---
        $genderMale = Employee::where('status', 'active')->where('gender', 'male')->count();
        $genderFemale = Employee::where('status', 'active')->where('gender', 'female')->count();

        // --- Position Count ---
        $positionCount = \App\Models\Position::count();

        // --- Recent Leaves ---
        $recentLeaves = Leave::with('employee')
            ->latest()->take(5)->get();

        // --- New Employees ---
        $newEmployees = Employee::with(['department', 'position'])
            ->latest()->take(5)->get();

        return view('dashboard.hrd', compact(
            'totalActiveEmployees', 'totalAllEmployees', 'totalLeavePending',
            'totalAttendanceToday', 'newHiresThisMonth',
            'attendanceToday', 'attendanceTrend',
            'leaveByStatus',
            'employeesByDept',
            'activeCount', 'inactiveCount', 'resignedCount',
            'genderMale', 'genderFemale',
            'positionCount', 'recentLeaves', 'newEmployees'
        ));
    }

    public function employee()
    {
        $employee = Auth::user()->employee;

        if (!$employee) {
            return view('dashboard.employee', [
                'employee' => null,
                'attendanceThisMonth' => 0,
                'lastSalary' => null,
                'recentSlip' => null,
                'attendanceHistory' => collect(),
                'salaryHistory' => collect(),
                'attendanceBreakdown' => collect(),
            ]);
        }

        // --- Stats ---
        $attendanceThisMonth = Attendance::where('employee_id', $employee->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->where('status', 'present')
            ->count();

        $lastSalary = Payroll::where('employee_id', $employee->id)
            ->where('status', 'paid')
            ->latest()->first();

        $recentSlip = SalarySlip::with('payroll')
            ->whereHas('payroll', function ($q) use ($employee) {
                $q->where('employee_id', $employee->id);
            })
            ->latest()
            ->first();

        // --- Personal Attendance History (last 6 months) ---
        $attendanceHistory = collect();
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $present = Attendance::where('employee_id', $employee->id)
                ->whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'present')
                ->count();
            $sick = Attendance::where('employee_id', $employee->id)
                ->whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'sick')
                ->count();
            $permit = Attendance::where('employee_id', $employee->id)
                ->whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'permit')
                ->count();
            $absent = Attendance::where('employee_id', $employee->id)
                ->whereMonth('date', $m->month)
                ->whereYear('date', $m->year)
                ->where('status', 'absent')
                ->count();
            $attendanceHistory->push([
                'month' => $m->translatedFormat('M'),
                'present' => $present,
                'sick' => $sick,
                'permit' => $permit,
                'absent' => $absent,
            ]);
        }

        // --- Salary History (last 6 paid) ---
        $salaryHistory = Payroll::where('employee_id', $employee->id)
            ->where('status', 'paid')
            ->latest()->take(6)->get()
            ->reverse()
            ->map(function ($p) {
                return [
                    'label' => \Carbon\Carbon::create()->month($p->month)->translatedFormat('M') . ' ' . $p->year,
                    'amount' => (int) $p->net_salary,
                ];
            });

        // --- This month attendance breakdown ---
        $attendanceBreakdown = Attendance::selectRaw('status, COUNT(*) as count')
            ->where('employee_id', $employee->id)
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->groupBy('status')
            ->pluck('count', 'status');

        return view('dashboard.employee', compact(
            'employee', 'attendanceThisMonth', 'lastSalary', 'recentSlip',
            'attendanceHistory', 'salaryHistory', 'attendanceBreakdown'
        ));
    }
}
