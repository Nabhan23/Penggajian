<?php

namespace App\Http\Controllers;

use App\Exports\EmployeeExport;
use App\Exports\PayrollExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        return view('reports.index');
    }

    public function employee(Request $request)
    {
        $startDate = $request->start_date ?? now()->startOfMonth()->toDateString();
        $endDate = $request->end_date ?? now()->endOfMonth()->toDateString();

        $query = \App\Models\Employee::with(['department', 'position']);

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->export_excel) {
            return Excel::download(new EmployeeExport($startDate, $endDate), 'laporan-karyawan.xlsx');
        }

        if ($request->export_pdf) {
            $employees = $query->get();
            $pdf = Pdf::loadView('reports.employee_pdf', compact('employees'))->setPaper('a4', 'landscape');
            return $pdf->download('laporan-karyawan.pdf');
        }

        $employees = $query->get();
        $departments = \App\Models\Department::all();
        return view('reports.employee', compact('employees', 'departments'));
    }

    public function attendance(Request $request)
    {
        $query = \App\Models\Attendance::with('employee');

        if ($request->filled('month')) {
            $query->whereMonth('date', $request->month);
        }
        if ($request->filled('year')) {
            $query->whereYear('date', $request->year);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->export_excel) {
            return Excel::download(new \App\Exports\AttendanceExport($request->start_date, $request->end_date), 'laporan-absensi.xlsx');
        }
        if ($request->export_pdf) {
            $attendances = $query->get();
            $pdf = Pdf::loadView('reports.attendance_pdf', compact('attendances'))->setPaper('a4');
            return $pdf->download('laporan-absensi.pdf');
        }
        $attendances = $query->get();
        return view('reports.attendance', compact('attendances'));
    }

    public function payroll(Request $request)
    {
        $query = \App\Models\Payroll::with(['employee', 'department', 'position']);

        if ($request->filled('month')) {
            $query->where('month', $request->month);
        }
        if ($request->filled('year')) {
            $query->where('year', $request->year);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->export_excel) {
            return Excel::download(new PayrollExport($request->month, $request->year), 'laporan-penggajian.xlsx');
        }
        if ($request->export_pdf) {
            $payrolls = $query->get();
            $pdf = Pdf::loadView('reports.payroll_pdf', compact('payrolls'))->setPaper('a4', 'landscape');
            return $pdf->download('laporan-penggajian.pdf');
        }
        $payrolls = $query->get();
        return view('reports.payroll', compact('payrolls'));
    }
}
