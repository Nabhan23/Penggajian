@extends('layouts.app')
@section('title', 'Edit Karyawan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Edit Karyawan</h4>
        <a href="{{ route($routePrefix . 'employees.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route($routePrefix . 'employees.update', $employee) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="full_name" class="form-control @error('full_name') is-invalid @enderror" value="{{ old('full_name', $employee->full_name) }}" required>
                    @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">NIK</label>
                    <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik', $employee->nik) }}" required>
                    @error('nik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">No. HP</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $employee->phone) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Tempat Lahir</label>
                    <input type="text" name="birth_place" class="form-control" value="{{ old('birth_place', $employee->birth_place) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Tanggal Lahir</label>
                    <input type="date" name="birth_date" class="form-control" value="{{ old('birth_date', $employee->birth_date?->format('Y-m-d')) }}">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Jenis Kelamin</label>
                    <select name="gender" class="form-select">
                        <option value="male" {{ old('gender', $employee->gender)=='male'?'selected':'' }}>Laki-laki</option>
                        <option value="female" {{ old('gender', $employee->gender)=='female'?'selected':'' }}>Perempuan</option>
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Departemen</label>
                    <select name="department_id" class="form-select">
                        @foreach($departments as $d)
                            <option value="{{ $d->id }}" {{ old('department_id', $employee->department_id)==$d->id?'selected':'' }}>{{ $d->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Jabatan</label>
                    <select name="position_id" class="form-select">
                        @foreach($positions as $p)
                            <option value="{{ $p->id }}" {{ old('position_id', $employee->position_id)==$p->id?'selected':'' }}>{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Gaji Pokok</label>
                    <input type="number" name="base_salary" class="form-control @error('base_salary') is-invalid @enderror" value="{{ old('base_salary', $employee->base_salary) }}" required>
                    @error('base_salary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Tanggal Masuk</label>
                    <input type="date" name="hire_date" class="form-control" value="{{ old('hire_date', $employee->hire_date?->format('Y-m-d')) }}" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" {{ old('status', $employee->status)=='active'?'selected':'' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $employee->status)=='inactive'?'selected':'' }}>Tidak Aktif</option>
                        <option value="resigned" {{ old('status', $employee->status)=='resigned'?'selected':'' }}>Resigned</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label">Alamat</label>
                    <textarea name="address" class="form-control" rows="2">{{ old('address', $employee->address) }}</textarea>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Update</button>
                <a href="{{ route($routePrefix . 'employees.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div></div>
@endsection
