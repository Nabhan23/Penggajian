<?php

namespace App\Http\Controllers;

use App\Http\Requests\AttendanceRequest;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\Notification;
use App\Models\Payroll;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $query = Attendance::with('employee');
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        $attendances = $query->paginate(20);
        $employees = Employee::all();
        return view('attendances.index', compact('attendances', 'employees'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('attendances.create', compact('employees'));
    }

    public function store(AttendanceRequest $request)
    {
        $data = $request->validated();
        $attendance = Attendance::updateOrCreate(
            ['employee_id' => $data['employee_id'], 'date' => $data['date']],
            $data
        );
        $action = $attendance->wasRecentlyCreated ? 'ditambahkan' : 'diperbarui';

        // Notify employee when HRD/admin updates their attendance
        try {
            $employee = $attendance->employee;
            if ($employee && $employee->user) {
                $statusLabels = ['present' => 'Hadir', 'sick' => 'Sakit', 'permit' => 'Izin', 'absent' => 'Alpha'];
                $attDate = \Carbon\Carbon::parse($attendance->date);
                Notification::create([
                    'user_id' => $employee->user->id,
                    'type' => 'attendance_updated',
                    'data' => [
                        'date' => $attDate->format('d/m/Y'),
                        'date_raw' => $attDate->format('Y-m-d'),
                        'status' => $attendance->status,
                        'status_label' => $statusLabels[$attendance->status] ?? $attendance->status,
                        'action' => $action,
                    ],
                    'link' => route('employee.attendances.index', ['date' => $attDate->format('Y-m-d')]),
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal membuat notifikasi absensi: ' . $e->getMessage());
        }

        return redirect()->route($this->getRoutePrefix() . 'attendances.index')->with('success', 'Absensi berhasil ' . $action . '.');
    }

    public function edit(Attendance $attendance)
    {
        $employees = Employee::all();
        return view('attendances.edit', compact('attendance', 'employees'));
    }

    public function update(AttendanceRequest $request, Attendance $attendance)
    {
        $data = $request->validated();

        // Cek jika employee/date diubah, pastikan tidak bentrok unique constraint
        if ($data['employee_id'] != $attendance->employee_id || $data['date'] != $attendance->date) {
            $existing = Attendance::where('employee_id', $data['employee_id'])
                ->whereDate('date', $data['date'])
                ->where('id', '!=', $attendance->id)
                ->first();
            if ($existing) {
                return back()->with('error', 'Absensi untuk karyawan ini pada tanggal tersebut sudah ada.');
            }
        }

        $employeeName = $attendance->employee->full_name ?? 'Karyawan';
        $attendance->update($data);
        return redirect()->route($this->getRoutePrefix() . 'attendances.index')
            ->with('success', 'Absensi ' . $employeeName . ' tanggal ' . $data['date'] . ' berhasil diperbarui. Status: ' . $data['status']);
    }

    public function destroy(Attendance $attendance)
    {
        $attendance->delete();
        return redirect()->route($this->getRoutePrefix() . 'attendances.index')->with('success', 'Absensi berhasil dihapus.');
    }

    public function quickAttendance(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'action' => 'required|in:checkin,checkout',
            'date' => 'nullable|date',
        ]);

        $employeeId = $request->employee_id;
        $date = $request->date ?? now()->toDateString();
        $employee = Employee::find($employeeId);

        if ($request->action === 'checkin') {
            $attendance = Attendance::firstOrCreate(
                ['employee_id' => $employeeId, 'date' => $date],
                ['check_in' => now()->format('H:i'), 'status' => 'present']
            );

            if (!$attendance->wasRecentlyCreated && empty($attendance->check_in)) {
                $attendance->update(['check_in' => now()->format('H:i')]);
            }

            // Notify employee
            try {
                if ($employee && $employee->user) {
                    Notification::create([
                        'user_id' => $employee->user->id,
                        'type' => 'attendance_updated',
                        'data' => [
                            'date' => \Carbon\Carbon::parse($date)->format('d/m/Y'),
                            'date_raw' => $date,
                            'status' => 'present',
                            'status_label' => 'Hadir',
                            'action' => 'check-in oleh ' . (Auth::user()->name ?? 'Admin/HRD'),
                        ],
                        'link' => route('employee.attendances.index', ['date' => $date]),
                    ]);
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal membuat notifikasi absensi: ' . $e->getMessage());
            }

            return back()->with('success', 'Check-in berhasil untuk ' . ($employee->full_name ?? 'Karyawan'));
        }

        if ($request->action === 'checkout') {
            $attendance = Attendance::where('employee_id', $employeeId)
                ->whereDate('date', $date)
                ->first();

            if (!$attendance) {
                return back()->with('error', 'Karyawan belum melakukan check-in hari ini.');
            }

            $attendance->update(['check_out' => now()->format('H:i')]);
            return back()->with('success', 'Check-out berhasil untuk ' . ($employee->full_name ?? 'Karyawan'));
        }

        return back()->with('error', 'Aksi tidak valid.');
    }

    public function checkIn(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }
        $attendance = Attendance::firstOrCreate(
            ['employee_id' => $employee->id, 'date' => now()->toDateString()],
            ['check_in' => now()->format('H:i'), 'status' => 'present']
        );
        return back()->with('success', 'Check in berhasil.');
    }

    public function checkOut(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }
        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('date', now()->toDateString())
            ->firstOrFail();
        $attendance->update(['check_out' => now()->format('H:i')]);
        return back()->with('success', 'Check out berhasil.');
    }

    public function employeeHistory(Employee $employee, Request $request)
    {
        $employee->load(['department', 'position']);

        $attendances = Attendance::where('employee_id', $employee->id)
            ->when($request->filled('month'), fn($q) => $q->whereMonth('date', $request->month))
            ->when($request->filled('year'), fn($q) => $q->whereYear('date', $request->year))
            ->orderBy('date', 'desc')
            ->paginate(20);

        // Summary statistics
        $summary = Attendance::where('employee_id', $employee->id)
            ->when($request->filled('month'), fn($q) => $q->whereMonth('date', $request->month))
            ->when($request->filled('year'), fn($q) => $q->whereYear('date', $request->year))
            ->selectRaw("
                COUNT(*) as total,
                SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as total_present,
                SUM(CASE WHEN status = 'sick' THEN 1 ELSE 0 END) as total_sick,
                SUM(CASE WHEN status = 'permit' THEN 1 ELSE 0 END) as total_permit,
                SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as total_absent,
                SUM(CASE WHEN status = 'late' THEN 1 ELSE 0 END) as total_late
            ")
            ->first();

        // Leave & permit summary for the same period
        $leaveBaseQuery = Leave::where('employee_id', $employee->id)
            ->where('status', 'approved')
            ->when($request->filled('month'), function($q) use ($request) {
                $q->whereMonth('start_date', $request->month);
            })
            ->when($request->filled('year'), function($q) use ($request) {
                $q->whereYear('start_date', $request->year);
            });

        $leaveCounts = (clone $leaveBaseQuery)
            ->selectRaw("
                COUNT(*) as total_all,
                SUM(CASE WHEN type = 'annual' THEN 1 ELSE 0 END) as total_annual,
                SUM(CASE WHEN type = 'sick' THEN 1 ELSE 0 END) as total_sick,
                SUM(CASE WHEN type = 'personal' THEN 1 ELSE 0 END) as total_personal
            ")
            ->first();

        $totalDays = (clone $leaveBaseQuery)->get()->sum(
            fn($l) => \Carbon\Carbon::parse($l->start_date)->diffInDays(\Carbon\Carbon::parse($l->end_date)) + 1
        );

        $leaveSummary = (object) [
            'total_annual' => $leaveCounts->total_annual ?? 0,
            'total_sick' => $leaveCounts->total_sick ?? 0,
            'total_personal' => $leaveCounts->total_personal ?? 0,
            'total_all' => $leaveCounts->total_all ?? 0,
            'total_days' => $totalDays,
        ];

        // Pending leaves
        $pendingLeaves = Leave::where('employee_id', $employee->id)
            ->where('status', 'pending')
            ->when($request->filled('month'), fn($q) => $q->whereMonth('start_date', $request->month))
            ->when($request->filled('year'), fn($q) => $q->whereYear('start_date', $request->year))
            ->latest('start_date')
            ->get();

        // Recent leaves for the table
        $recentLeaves = Leave::where('employee_id', $employee->id)
            ->with('approver')
            ->when($request->filled('month'), function($q) use ($request) {
                $q->whereMonth('start_date', $request->month);
            })
            ->when($request->filled('year'), function($q) use ($request) {
                $q->whereYear('start_date', $request->year);
            })
            ->latest('start_date')
            ->limit(5)
            ->get();

        // Annual leave balance
        $year = $request->filled('year') ? (int) $request->year : now()->year;
        $annualUsed = Leave::getAnnualLeaveUsed($employee->id, $year);
        $annualRemaining = Leave::getAnnualLeaveRemaining($employee->id, $year);
        $annualTotal = 12;

        $months = [];
        for ($i = 1; $i <= 12; $i++) {
            $months[$i] = \Carbon\Carbon::create()->month($i)->translatedFormat('F');
        }

        $currentYear = now()->year;
        $years = range($currentYear - 3, $currentYear + 1);

        return view('attendances.employee-history', compact(
            'employee', 'attendances', 'summary', 'months', 'years',
            'leaveSummary', 'pendingLeaves', 'recentLeaves',
            'annualUsed', 'annualRemaining', 'annualTotal'
        ));
    }

    public function myAttendance(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }
        $employees = Employee::all();
        $attendances = Attendance::where('employee_id', $employee->id)
            ->when($request->filled('date'), fn($q) => $q->whereDate('date', $request->date))
            ->when($request->filled('month'), fn($q) => $q->whereMonth('date', $request->month))
            ->when($request->filled('year'), fn($q) => $q->whereYear('date', $request->year))
            ->paginate(20);
        return view('attendances.index', compact('attendances', 'employees'));
    }
}
