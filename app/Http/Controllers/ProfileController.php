<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        $employee = $user->employee;
        $departments = Department::all();
        $positions = Position::all();
        return view('profile.edit', compact('user', 'employee', 'departments', 'positions'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $userRequest = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        ]);

        $employeeRequest = $request->validate([
            'nik' => 'nullable|string|max:255|unique:employees,nik,' . ($user->employee?->id ?? 'NULL'),
            'full_name' => 'nullable|string|max:255',
            'gender' => 'nullable|in:male,female',
            'birth_place' => 'nullable|string|max:255',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|max:20',
            'hire_date' => 'nullable|date',
            'base_salary' => 'nullable|numeric|min:0',
            'department_id' => 'nullable|exists:departments,id',
            'position_id' => 'nullable|exists:positions,id',
            'status' => 'nullable|in:active,inactive',
        ]);

        $user->update($userRequest);

        $hasEmployeeData = $request->filled('nik') || $request->filled('full_name') || $request->filled('gender') || 
            $request->filled('birth_place') || $request->filled('birth_date') || $request->filled('address') || 
            $request->filled('phone') || $request->filled('hire_date') || $request->filled('base_salary') || 
            $request->filled('department_id') || $request->filled('position_id') || $request->filled('status');

        if ($hasEmployeeData) {
            if (!$user->employee) {
                $employeeRequest['user_id'] = $user->id;
                $employeeRequest['nik'] = $employeeRequest['nik'] ?: $user->email;
                $employeeRequest['full_name'] = $employeeRequest['full_name'] ?: $user->name;
                $employeeRequest['hire_date'] = $employeeRequest['hire_date'] ?: now()->toDateString();
                $employeeRequest['status'] = $employeeRequest['status'] ?: 'active';
                Employee::create($employeeRequest);
            } else {
                $user->employee->update($employeeRequest);
            }
        }

        return redirect(route('profile.edit'))->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required', Password::defaults()],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        Auth::user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect(route('profile.edit'))->with('success', 'Password berhasil diperbarui.');
    }

    public function destroy(Request $request)
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
