@extends('layouts.app')
@section('title', 'Data Potongan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Data Potongan</h4>
        <a href="{{ route($routePrefix . 'deductions.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped datatable table-stack">
            <thead><tr><th>No</th><th>Nama</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($deductions as $d)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $d->name }}</td>
                        <td>Rp {{ number_format($d->amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $d->is_active ? 'success' : 'secondary' }}">{{ $d->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <a href="{{ route($routePrefix . 'deductions.edit', $d) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route($routePrefix . 'deductions.destroy', $d) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Potongan', '{{ $d->name }} akan dihapus permanent?', 'Ya, Hapus!', '#dc3545')">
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
        {{ $deductions->links() }}
    </div></div>
@endsection
@section('scripts')

@endsection
