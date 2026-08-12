@extends('layouts.app')
@section('title', 'Detail Penggajian')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Detail Penggajian</h4>
        <a href="{{ route($routePrefix . 'payrolls.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6"><strong>Karyawan:</strong> {{ $payroll->employee->full_name ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Departemen:</strong> {{ $payroll->department->name ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Periode:</strong> {{ sprintf('%02d', $payroll->month) }}/{{ $payroll->year }}</div>
            <div class="col-12 col-md-6"><strong>Status:</strong> <span class="badge bg-{{ $payroll->status == 'paid' ? 'success' : 'warning' }}">{{ ucfirst($payroll->status) }}</span></div>
            <div class="col-12 col-md-6"><strong>Gaji Pokok:</strong> Rp {{ number_format($payroll->base_salary ?? 0, 0, ',', '.') }}</div>
            <div class="col-12 col-md-6"><strong>Tunjangan:</strong> Rp {{ number_format($payroll->allowance_total ?? 0, 0, ',', '.') }}</div>
            <div class="col-12 col-md-6"><strong>Potongan:</strong> Rp {{ number_format($payroll->deduction_total ?? 0, 0, ',', '.') }}</div>
            <div class="col-12 col-md-6"><strong>Gaji Bersih:</strong> Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</div>
        </div>
        @if($payroll->status == 'draft' && Route::has($routePrefix . 'payrolls.mark-paid'))
            <div class="mt-3">
                <form action="{{ route($routePrefix . 'payrolls.mark-paid', $payroll) }}" method="POST" class="d-inline">@csrf
                    <button class="btn btn-success" onclick="return confirm('Tandai sudah dibayar?')"><i class="bi bi-check-circle me-1"></i> Tandai Dibayar</button>
                </form>
            </div>
        @endif
    </div></div>
@endsection
