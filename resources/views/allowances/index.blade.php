@extends('layouts.app')
@section('title', 'Data Tunjangan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Data Tunjangan</h4>
        <a href="{{ route($routePrefix . 'allowances.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="table-responsive">
        <table class="table table-striped datatable table-stack">
            <thead><tr><th>No</th><th>Nama</th><th>Jumlah</th><th>Status</th><th>Aksi</th></tr></thead>
            <tbody>
                @forelse($allowances as $al)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $al->name }}</td>
                        <td>Rp {{ number_format($al->amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $al->is_active ? 'success' : 'secondary' }}">{{ $al->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <a href="{{ route($routePrefix . 'allowances.edit', $al) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route($routePrefix . 'allowances.destroy', $al) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Tunjangan', '{{ $al->name }} akan dihapus permanent?', 'Ya, Hapus!', '#dc3545')">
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
        {{ $allowances->links() }}
    </div></div>
@endsection
@section('scripts')

@endsection
