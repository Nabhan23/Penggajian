@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
    @php $role = Auth::user()->role?->slug; @endphp
    <div class="mb-3"><h4 class="fw-bold">Laporan</h4></div>
    <div class="row g-3">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body text-center">
                <i class="bi bi-people fs-1 text-primary mb-2"></i>
                <h5>Laporan Karyawan</h5>
                <a href="{{ route($routePrefix . 'reports.employee') }}" class="btn btn-primary w-100 mb-2">Lihat Laporan</a>
                <form method="GET" action="{{ route($routePrefix . 'reports.employee') }}" class="d-inline">
                    <input type="hidden" name="export_excel" value="1">
                    <button class="btn btn-success btn-sm w-100">Export Excel</button>
                </form>
            </div></div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body text-center">
                <i class="bi bi-calendar-check fs-1 text-success mb-2"></i>
                <h5>Laporan Absensi</h5>
                <a href="{{ route($routePrefix . 'reports.attendance') }}" class="btn btn-primary w-100 mb-2">Lihat Laporan</a>
                <form method="GET" action="{{ route($routePrefix . 'reports.attendance') }}" class="d-inline">
                    <input type="hidden" name="export_excel" value="1">
                    <button class="btn btn-success btn-sm w-100">Export Excel</button>
                </form>
            </div></div>
        </div>
        @if($role === 'admin')
        <div class="col-md-4">
            <div class="card border-0 shadow-sm"><div class="card-body text-center">
                <i class="bi bi-cash-stack fs-1 text-warning mb-2"></i>
                <h5>Laporan Penggajian</h5>
                <a href="{{ route($routePrefix . 'reports.payroll') }}" class="btn btn-primary w-100 mb-2">Lihat Laporan</a>
                <form method="GET" action="{{ route($routePrefix . 'reports.payroll') }}" class="d-inline">
                    <input type="hidden" name="export_excel" value="1">
                    <button class="btn btn-success btn-sm w-100">Export Excel</button>
                </form>
            </div></div>
        </div>
        @endif
    </div>
@endsection
