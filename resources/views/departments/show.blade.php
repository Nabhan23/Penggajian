@extends('layouts.app')
@section('title', 'Detail Departemen')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">Detail Departemen</h4>
    <div class="d-flex gap-2">
        <a href="{{ route($routePrefix . 'departments.edit', $department) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
        <a href="{{ route($routePrefix . 'departments.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="fw-semibold text-muted small">Nama Departemen</label>
                <p class="mb-0">{{ $department->name }}</p>
            </div>
            <div class="col-12 col-md-6">
                <label class="fw-semibold text-muted small">Jumlah Karyawan</label>
                <p class="mb-0">{{ $department->employees_count ?? $department->employees()->count() }}</p>
            </div>
            @if($department->description)
            <div class="col-12">
                <label class="fw-semibold text-muted small">Deskripsi</label>
                <p class="mb-0">{{ $department->description }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
