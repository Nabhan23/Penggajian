@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="mb-3">
    <h4 class="fw-bold"><i class="bi bi-person-circle me-2"></i>Profil Saya</h4>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-3">
    {{-- Informasi Akun --}}
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-shield-lock me-2"></i>Informasi Akun</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', auth()->user()->name) }}" required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email', auth()->user()->email) }}" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Simpan Akun</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Informasi Karyawan --}}
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-person-badge me-2"></i>Data Karyawan</h6>
            </div>
            <div class="card-body">
                @if($employee)
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf @method('PATCH')
                    <input type="hidden" name="name" value="{{ auth()->user()->name }}">
                    <input type="hidden" name="email" value="{{ auth()->user()->email }}">

                    @php
                        $isEmployee = auth()->user()->role?->slug === 'employee';
                    @endphp

                    {{-- NIK (readonly untuk semua) --}}
                    <div class="mb-2">
                        <label class="form-label text-muted small">NIK</label>
                        <input type="text" class="form-control form-control-sm" value="{{ $employee->nik }}" readonly>
                    </div>

                    {{-- Nama Lengkap (editable) --}}
                    <div class="mb-2">
                        <label class="form-label text-muted small">Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control form-control-sm @error('full_name') is-invalid @enderror" value="{{ old('full_name', $employee->full_name) }}">
                        @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- No HP --}}
                    <div class="mb-2">
                        <label class="form-label text-muted small">No. HP</label>
                        <input type="text" name="phone" class="form-control form-control-sm @error('phone') is-invalid @enderror" value="{{ old('phone', $employee->phone) }}">
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    {{-- Tempat & Tanggal Lahir --}}
                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label text-muted small">Tempat Lahir</label>
                            <input type="text" name="birth_place" class="form-control form-control-sm" value="{{ old('birth_place', $employee->birth_place) }}">
                        </div>
                        <div class="col">
                            <label class="form-label text-muted small">Tanggal Lahir</label>
                            <input type="date" name="birth_date" class="form-control form-control-sm" value="{{ old('birth_date', $employee->birth_date?->format('Y-m-d')) }}">
                        </div>
                    </div>

                    {{-- Jenis Kelamin --}}
                    <div class="mb-2">
                        <label class="form-label text-muted small">Jenis Kelamin</label>
                        <select name="gender" class="form-select form-select-sm">
                            <option value="">-- Pilih --</option>
                            <option value="male" {{ old('gender', $employee->gender)=='male'?'selected':'' }}>Laki-laki</option>
                            <option value="female" {{ old('gender', $employee->gender)=='female'?'selected':'' }}>Perempuan</option>
                        </select>
                    </div>

                    {{-- Alamat --}}
                    <div class="mb-2">
                        <label class="form-label text-muted small">Alamat</label>
                        <textarea name="address" class="form-control form-control-sm" rows="2">{{ old('address', $employee->address) }}</textarea>
                    </div>

                    {{-- Info Tambahan (readonly untuk karyawan) --}}
                    @if(!$isEmployee)
                    <hr>
                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label text-muted small">Departemen</label>
                            <select name="department_id" class="form-select form-select-sm">
                                @foreach($departments as $d)
                                    <option value="{{ $d->id }}" {{ old('department_id', $employee->department_id)==$d->id?'selected':'' }}>{{ $d->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col">
                            <label class="form-label text-muted small">Jabatan</label>
                            <select name="position_id" class="form-select form-select-sm">
                                @foreach($positions as $p)
                                    <option value="{{ $p->id }}" {{ old('position_id', $employee->position_id)==$p->id?'selected':'' }}>{{ $p->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label text-muted small">Gaji Pokok</label>
                            <input type="number" name="base_salary" class="form-control form-control-sm" value="{{ old('base_salary', $employee->base_salary) }}">
                        </div>
                        <div class="col">
                            <label class="form-label text-muted small">Tanggal Masuk</label>
                            <input type="date" name="hire_date" class="form-control form-control-sm" value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-muted small">Status</label>
                        <select name="status" class="form-select form-select-sm">
                            <option value="active" {{ old('status', $employee->status)=='active'?'selected':'' }}>Aktif</option>
                            <option value="inactive" {{ old('status', $employee->status)=='inactive'?'selected':'' }}>Tidak Aktif</option>
                            <option value="resigned" {{ old('status', $employee->status)=='resigned'?'selected':'' }}>Resigned</option>
                        </select>
                    </div>
                    @else
                    {{-- Tampilkan info departemen/jabatan sebagai readonly --}}
                    <hr>
                    <div class="row g-2 mb-2">
                        <div class="col">
                            <label class="form-label text-muted small">Departemen</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $employee->department?->name ?? '-' }}" readonly>
                        </div>
                        <div class="col">
                            <label class="form-label text-muted small">Jabatan</label>
                            <input type="text" class="form-control form-control-sm" value="{{ $employee->position?->name ?? '-' }}" readonly>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label text-muted small">Status</label>
                        <input type="text" class="form-control form-control-sm" value="{{ $employee->status === 'active' ? 'Aktif' : ($employee->status === 'resigned' ? 'Resigned' : 'Tidak Aktif') }}" readonly>
                    </div>
                    @endif

                    <div class="mt-3">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Simpan Data Karyawan</button>
                    </div>
                </form>
                @else
                <div class="text-center py-4">
                    <i class="bi bi-exclamation-circle text-warning" style="font-size:2rem"></i>
                    <p class="mt-2 text-muted">Data karyawan belum terdaftar. Hubungi HRD/Admin.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Ubah Password --}}
    <div class="col-12 col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0 pt-3">
                <h6 class="fw-bold mb-0"><i class="bi bi-key me-2"></i>Ubah Password</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.password.update') }}">
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="current_password" class="form-control @error('current_password') is-invalid @enderror" required>
                        @error('current_password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i>Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection