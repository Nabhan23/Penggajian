@extends('layouts.app')
@section('title', 'Tambah Tunjangan')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Tambah Tunjangan</h4>
        <a href="{{ route($routePrefix . 'allowances.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route($routePrefix . 'allowances.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Nama</label>
                    <input type="text" name="name" class="form-control" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Jumlah (Rp)</label>
                    <input type="number" name="amount" class="form-control" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Aktif</label>
                    <select name="is_active" class="form-select">
                        <option value="1">Ya</option>
                        <option value="0">Tidak</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Simpan</button>
                <a href="{{ route($routePrefix . 'allowances.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div></div>
@endsection
