@extends('layouts.app')
@section('title', 'Detail Karyawan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h4 class="fw-bold mb-0">Detail Karyawan</h4>
        <div class="d-flex gap-2">
            @if(Route::has($routePrefix . 'attendances.employee-history'))
                <a href="{{ route($routePrefix . 'attendances.employee-history', $employee) }}" class="btn btn-info">
                    <i class="bi bi-calendar-check me-1"></i> Lihat Absensi
                </a>
            @endif
            <a href="{{ route($routePrefix . 'employees.edit', $employee) }}" class="btn btn-warning">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>
            <a href="{{ route($routePrefix . 'employees.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        </div>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6"><strong>Nama:</strong> {{ $employee->full_name }}</div>
            <div class="col-12 col-md-6"><strong>NIK:</strong> {{ $employee->nik }}</div>
            <div class="col-12 col-md-6"><strong>Email:</strong> {{ $employee->user->email ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>No. HP:</strong> {{ $employee->phone ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Tempat Lahir:</strong> {{ $employee->birth_place ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Tanggal Lahir:</strong> {{ $employee->birth_date ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Departemen:</strong> {{ $employee->department->name ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Jabatan:</strong> {{ $employee->position->name ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Gaji Pokok:</strong> Rp {{ number_format($employee->base_salary ?? 0, 0, ',', '.') }}</div>
            <div class="col-12 col-md-6"><strong>Tanggal Masuk:</strong> {{ $employee->hire_date }}</div>
            <div class="col-12 col-md-6"><strong>Status:</strong> <span class="badge bg-{{ $employee->status == 'active' ? 'success' : 'secondary' }}">{{ $employee->status }}</span></div>
            <div class="col-12"><strong>Alamat:</strong> {{ $employee->address ?? '-' }}</div>
        </div>
    </div></div>
@endsection
