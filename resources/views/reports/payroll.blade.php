@extends('layouts.app')
@section('title', 'Laporan Penggajian')
@section('content')
    <div class="mb-3"><h4 class="fw-bold">Laporan Penggajian</h4></div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="GET" action="{{ route($routePrefix . 'reports.payroll') }}" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="month" class="form-select">
                    <option value="">Bulan</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4">
                <select name="year" class="form-select">
                    <option value="">Tahun</option>
                    @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ request('year')==$y?'selected':'' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Filter</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped datatable">
                <thead><tr><th>No</th><th>Karyawan</th><th>Departemen</th><th>Jabatan</th><th>Periode</th><th>Gaji Bersih</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach($payrolls as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->employee->full_name ?? '-' }}</td>
                            <td>{{ $p->department->name ?? '-' }}</td>
                            <td>{{ sprintf('%02d', $p->month) }}/{{ $p->year }}</td>
                            <td>Rp {{ number_format($p->net_salary, 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $p->status == 'paid' ? 'success' : 'warning' }}">{{ ucfirst($p->status) }}</span></td>
                            <td>{{ $p->employee->position->name ?? '-' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div></div>
@endsection
@section('scripts')
<script>$(document).ready(function(){ $('.datatable').DataTable(); });</script>
@endsection
