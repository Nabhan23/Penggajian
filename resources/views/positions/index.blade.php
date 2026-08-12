@extends('layouts.app')
@section('title', 'Data Jabatan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Data Jabatan</h4>
        <a href="{{ route($routePrefix . 'positions.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah</a>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
            <table class="table table-striped datatable table-stack">
                <thead><tr><th>No</th><th>Nama</th><th>Departemen</th><th>Gaji Pokok</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($positions as $pos)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $pos->name }}</td>
                            <td>{{ $pos->department->name ?? '-' }}</td>
                            <td>Rp {{ number_format($pos->base_salary, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route($routePrefix . 'positions.edit', $pos) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route($routePrefix . 'positions.destroy', $pos) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Jabatan', '{{ $pos->name }} akan dihapus permanent?', 'Ya, Hapus!', '#dc3545')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
            </div>
            {{ $positions->links() }}
        </div>
    </div>
@endsection
@section('scripts')

@endsection
