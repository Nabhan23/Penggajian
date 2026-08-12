@extends('layouts.app')
@section('title', 'Laporan Karyawan')
@section('content')
    <div class="mb-3"><h4 class="fw-bold">Laporan Karyawan</h4></div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="GET" action="{{ route($routePrefix . 'reports.employee') }}" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="department_id" class="form-select">
                    <option value="">Semua Departemen</option>
                    @foreach($departments ?? [] as $d)
                        <option value="{{ $d->id }}" {{ request('department_id') == $d->id ? 'selected' : '' }}>{{ $d->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Tidak Aktif</option>
                    <option value="resigned" {{ request('status') == 'resigned' ? 'selected' : '' }}>Resigned</option>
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
                <thead><tr><th>No</th><th>NIK</th><th>Nama</th><th>Departemen</th><th>Jabatan</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($employees as $emp)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $emp->nik }}</td>
                            <td>{{ $emp->full_name }}</td>
                            <td>{{ $emp->department->name ?? '-' }}</td>
                            <td>{{ $emp->position->name ?? '-' }}</td>
                            <td><span class="badge bg-{{ $emp->status == 'active' ? 'success' : 'secondary' }}">{{ $emp->status }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Tidak ada data karyawan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div></div>
@endsection
@section('scripts')
<script>$(document).ready(function(){ $('.datatable').DataTable(); });</script>
@endsection
