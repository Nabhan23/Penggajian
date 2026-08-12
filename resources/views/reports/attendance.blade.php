@extends('layouts.app')
@section('title', 'Laporan Absensi')
@section('content')
    <div class="mb-3"><h4 class="fw-bold">Laporan Absensi</h4></div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="GET" action="{{ route($routePrefix . 'reports.attendance') }}" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="month" class="form-select">
                    <option value="">Semua Bulan</option>
                    @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <select name="year" class="form-select">
                    <option value="">Semua Tahun</option>
                    @for($y = date('Y'); $y >= 2020; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Filter</button>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" name="export_pdf" value="1" class="btn btn-danger w-100"><i class="bi bi-file-pdf me-1"></i> PDF</button>
            </div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped datatable">
                <thead><tr><th>No</th><th>Karyawan</th><th>Tanggal</th><th>Status</th><th>Check In</th><th>Check Out</th></tr></thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $att->employee->full_name ?? '-' }}</td>
                            <td>{{ $att->date }}</td>
                            <td>
                                @php
                                    $statusLabels = ['present' => 'Hadir', 'permit' => 'Izin', 'sick' => 'Sakit', 'absent' => 'Alpha'];
                                    $statusColors = ['present' => 'success', 'permit' => 'warning', 'sick' => 'danger', 'absent' => 'secondary'];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$att->status] ?? 'secondary' }}">{{ $statusLabels[$att->status] ?? ucfirst($att->status) }}</span>
                            </td>
                            <td>{{ $att->check_in ?? '-' }}</td>
                            <td>{{ $att->check_out ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Tidak ada data absensi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div></div>
@endsection
@section('scripts')
<script>$(document).ready(function(){ $('.datatable').DataTable(); });</script>
@endsection
