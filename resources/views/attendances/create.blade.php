@extends('layouts.app')
@section('title', 'Tambah Absensi')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Tambah Absensi</h4>
        <a href="{{ route($routePrefix . 'attendances.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route($routePrefix . 'attendances.store') }}">
            @csrf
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
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Check In</label>
                    <input type="time" name="check_in" class="form-control">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Check Out</label>
                    <input type="time" name="check_out" class="form-control">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select" required>
                        <option value="present">Hadir</option>
                        <option value="permit">Izin</option>
                        <option value="sick">Sakit</option>
                        <option value="absent">Tidak Hadir</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Simpan</button>
                <a href="{{ route($routePrefix . 'attendances.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div></div>
@endsection
