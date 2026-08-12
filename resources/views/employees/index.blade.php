@extends('layouts.app')
@section('title', 'Data Karyawan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Data Karyawan</h4>
        <div class="d-flex gap-2">
            <a href="{{ route($routePrefix . 'employees.export.excel') }}" class="btn btn-success"><i class="bi bi-file-earmark-excel me-1"></i> Export Excel</a>
            <a href="{{ route($routePrefix . 'employees.export.pdf') }}" class="btn btn-danger"><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</a>
            <a href="{{ route($routePrefix . 'employees.import') }}/import" class="btn btn-info text-white" data-bs-toggle="modal" data-bs-target="#importModal"><i class="bi bi-upload me-1"></i> Import</a>
            <a href="{{ route($routePrefix . 'employees.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah</a>
        </div>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route($routePrefix . 'employees.index') }}" class="row g-2 mb-3">
                <div class="col-md-8"><input type="text" name="search" class="form-control" placeholder="Cari karyawan..." value="{{ request('search') }}"></div>
                <div class="col-md-4"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Cari</button></div>
            </form>
            <div class="table-responsive">
                <table class="table table-striped datatable table-stack">
                    <thead><tr><th>No</th><th>NIK</th><th>Nama</th><th>Email</th><th>Departemen</th><th>Jabatan</th><th>Status</th><th>Aksi</th></tr></thead>
                    <tbody>
                        @forelse($employees as $emp)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $emp->nik }}</td>
                                <td>{{ $emp->full_name }}</td>
                                <td>{{ $emp->user->email ?? '-' }}</td>
                                <td>{{ $emp->department->name ?? '-' }}</td>
                                <td>{{ $emp->position->name ?? '-' }}</td>
                                <td><span class="badge bg-{{ $emp->status == 'active' ? 'success' : 'secondary' }}">{{ $emp->status }}</span></td>
                                <td>
                                    <a href="{{ route($routePrefix . 'employees.show', $emp) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route($routePrefix . 'employees.edit', $emp) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route($routePrefix . 'employees.destroy', $emp) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Karyawan', '{{ $emp->full_name }} ({{ $emp->nik }}) akan dihapus permanent?', 'Ya, Hapus!', '#dc3545')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            {{ $employees->links() }}
        </div>
    </div>
    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog"><div class="modal-content">
            <form method="POST" action="{{ route($routePrefix . 'employees.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Import Karyawan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body"><input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required></div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Import</button></div>
            </form>
        </div></div>
    </div>
@endsection
@section('scripts')

@endsection
