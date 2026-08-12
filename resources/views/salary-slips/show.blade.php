@extends('layouts.app')
@section('title', 'Detail Slip Gaji')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Detail Slip Gaji</h4>
        <a href="{{ route($routePrefix . 'salary-slips.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6"><strong>Karyawan:</strong> {{ $salarySlip->payroll->employee->full_name ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Periode:</strong> {{ $salarySlip->payroll ? sprintf('%02d', $salarySlip->payroll->month).'/'.$salarySlip->payroll->year : '-' }}</div>
            <div class="col-12 col-md-6"><strong>Gaji Bersih:</strong> Rp {{ number_format($salarySlip->payroll->net_salary ?? 0, 0, ',', '.') }}</div>
            <div class="col-12 col-md-6"><strong>Status:</strong> <span class="badge bg-success">Lunas</span></div>
        </div>
    </div></div>
@endsection
