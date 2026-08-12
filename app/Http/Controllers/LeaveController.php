<?php

namespace App\Http\Controllers;

use App\Http\Requests\LeaveRequest;
use App\Mail\LeaveNotification;
use App\Models\Employee;
use App\Models\Leave;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class LeaveController extends Controller
{
    public function index(Request $request)
    {
        $query = Leave::with(['employee', 'approver']);
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('employee_id')) {
            $query->where('employee_id', $request->employee_id);
        }
        $leaves = $query->paginate(10);
        $employees = Employee::all();
        return view('leaves.index', compact('leaves', 'employees'));
    }

    public function create()
    {
        $employees = Employee::all();
        return view('leaves.create', compact('employees'));
    }

    public function store(LeaveRequest $request)
    {
        $data = $request->validated();
        $data['status'] = 'pending';
        if (empty($data['employee_id'])) {
            $data['employee_id'] = Auth::user()->employee->id;
        }
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('leaves', 'public');
        }
        Leave::create($data);
        return redirect()->route($this->getRoutePrefix() . 'leaves.index')->with('success', 'Pengajuan cuti berhasil dikirim.');
    }

    public function createMyLeave()
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }
        $annualLeaveRemaining = Leave::getAnnualLeaveRemaining($employee->id);
        return view('leaves.create', [
            'employees' => collect(),
            'annualLeaveRemaining' => $annualLeaveRemaining,
        ]);
    }

    public function storeMyLeave(LeaveRequest $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }
        $data = $request->validated();
        $data['employee_id'] = $employee->id;
        $data['status'] = 'pending';
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('leaves', 'public');
        }
        $leave = Leave::create($data);

        // Send in-app notification to HRD & Admin users
        try {
            $notifUsers = User::whereHas('role', fn($q) => $q->whereIn('slug', ['hrd', 'admin']))->get();
            $notifData = [
                'employee_name' => $employee->full_name,
                'employee_nik' => $employee->nik,
                'type' => $leave->type,
                'start_date' => $leave->start_date,
                'end_date' => $leave->end_date,
                'reason' => $leave->reason,
                'leave_id' => $leave->id,
            ];
            foreach ($notifUsers as $u) {
                \App\Models\Notification::create([
                    'user_id' => $u->id,
                    'type' => 'leave_applied',
                    'data' => $notifData,
                    'link' => route($u->role->slug . '.leaves.index'),
                ]);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal membuat notifikasi: ' . $e->getMessage());
        }

        // Send email notification to HRD users
        try {
            $hrdUsers = User::whereHas('role', fn($q) => $q->where('slug', 'hrd'))->get();
            foreach ($hrdUsers as $hrd) {
                if ($hrd->email) {
                    Mail::to($hrd->email)->send(new LeaveNotification($leave));
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal mengirim notifikasi cuti: ' . $e->getMessage());
            session()->flash('warning', 'Pengajuan tersimpan, namun notifikasi email gagal dikirim ke HRD.');
        }

        return redirect()->route('employee.leaves.index')->with('success', 'Pengajuan cuti berhasil dikirim.');
    }

    public function show(Leave $leave)
    {
        $leave->load(['employee', 'approver']);
        return view('leaves.show', compact('leave'));
    }

    public function approve(Leave $leave)
    {
        $leave->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
        ]);

        // Notify employee
        $this->createLeaveStatusNotification($leave, 'leave_approved', 'Cuti disetujui');

        return back()->with('success', 'Cuti berhasil disetujui.');
    }

    public function reject(Request $request, Leave $leave)
    {
        $request->validate(['rejection_reason' => 'required|string']);
        $leave->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => Auth::id(),
        ]);

        // Notify employee
        $this->createLeaveStatusNotification($leave, 'leave_rejected', 'Cuti ditolak');

        return back()->with('success', 'Cuti berhasil ditolak.');
    }

    private function createLeaveStatusNotification(Leave $leave, string $type, string $label): void
    {
        try {
            $employeeUser = $leave->employee?->user;
            if (!$employeeUser) return;

            $notifData = [
                'employee_name' => $leave->employee->full_name,
                'type' => $leave->type,
                'start_date' => $leave->start_date,
                'end_date' => $leave->end_date,
                'status' => $leave->status,
                'rejection_reason' => $leave->rejection_reason,
            ];

            \App\Models\Notification::create([
                'user_id' => $employeeUser->id,
                'type' => $type,
                'data' => $notifData,
                'link' => route('employee.leaves.index'),
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal membuat notifikasi status cuti: ' . $e->getMessage());
        }
    }

    public function myLeaves(Request $request)
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return back()->with('error', 'Data karyawan tidak ditemukan.');
        }
        $employees = Employee::all();
        $leaves = Leave::where('employee_id', $employee->id)
            ->when($request->filled('status'), fn($q) => $q->where('status', $request->status))
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('leaves.index', compact('leaves', 'employees'));
    }
}
