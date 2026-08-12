@extends('layouts.app')
@section('title', 'Tambah Penggajian')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Tambah Penggajian</h4>
        <a href="{{ route($routePrefix . 'payrolls.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route($routePrefix . 'payrolls.store') }}">
            @csrf
            <input type="hidden" name="status" value="draft">
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Karyawan</label>
                    <select name="employee_id" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        @foreach($employees as $e)
                            <option value="{{ $e->id }}">{{ $e->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Bulan</label>
                    <select name="month" class="form-select" required>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ date('n')==$m?'selected':'' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Tahun</label>
                    <select name="year" class="form-select" required>
                        @for($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ date('Y')==$y?'selected':'' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Simpan</button>
                <a href="{{ route($routePrefix . 'payrolls.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div></div>
@endsection
