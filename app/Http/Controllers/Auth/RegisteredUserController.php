<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Role;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request): View
    {
        $roles = Role::whereIn('slug', ['hrd', 'employee'])->get();
        $roleSlug = $request->query('role');
        $selectedRoleId = $roles->where('slug', $roleSlug)->first()?->id;

        return view('auth.register', [
            'roles' => $roles,
            'selectedRoleId' => $selectedRoleId,
        ]);
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'role_id' => ['required', 'exists:roles,id'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar, silakan gunakan email lain.',
            'role_id.required' => 'Pilih peran terlebih dahulu.',
            'role_id.exists' => 'Peran yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.lowercase' => 'Password harus mengandung huruf kecil (a-z).',
            'password.uppercase' => 'Password harus mengandung huruf besar (A-Z).',
            'password.numbers' => 'Password harus mengandung angka (0-9).',
            'password.symbols' => 'Password harus mengandung simbol (!@#$% dll).',
        ]);

        $role = Role::findOrFail($request->role_id);

        Log::info('REGISTER ATTEMPT', [
            'name' => $request->name,
            'email' => $request->email,
            'role_id' => $request->role_id,
            'role_slug' => $role->slug,
            'password_length' => strlen($request->password),
        ]);

        if (!in_array($role->slug, ['hrd', 'employee'])) {
            throw ValidationException::withMessages([
                'role_id' => ['Peran yang dipilih tidak valid.'],
            ]);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role_id' => $request->role_id,
        ]);

        // Auto-create Employee record for employee role so they can use the system immediately
        if ($role->slug === 'employee') {
            Employee::create([
                'user_id' => $user->id,
                'nik' => 'EMP' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'full_name' => $request->name,
                'email' => $request->email,
                'hire_date' => now()->toDateString(),
                'status' => 'active',
                'base_salary' => 0,
            ]);
        }

        event(new Registered($user));

        return redirect()->route('register')
            ->with('success', 'Akun berhasil dibuat! Silakan login.')
            ->with('registered_name', $request->name);
    }
}
