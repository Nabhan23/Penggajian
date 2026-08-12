@extends('layouts.app')
@section('title', 'Data Departemen')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Data Departemen</h4>
        <a href="{{ route($routePrefix . 'departments.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route($routePrefix . 'departments.index') }}" class="row g-2 mb-3">
                <div class="col-md-8"><input type="text" name="search" class="form-control" placeholder="Cari departemen..." value="{{ request('search') }}"></div>
                <div class="col-md-4"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Cari</button></div>
            </form>
            <div class="table-responsive">
            <table class="table table-striped datatable table-stack">
                <thead><tr><th>No</th><th>Nama</th><th>Deskripsi</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($departments as $dept)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $dept->name }}</td>
                            <td>{{ $dept->description ?? '-' }}</td>
                            <td>
                                <a href="{{ route($routePrefix . 'departments.edit', $dept) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route($routePrefix . 'departments.destroy', $dept) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Departemen', '{{ $dept->name }} akan dihapus permanent?', 'Ya, Hapus!', '#dc3545')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            {{ $departments->links() }}
        </div>
    </div>
@endsection
@section('scripts')

@endsection
