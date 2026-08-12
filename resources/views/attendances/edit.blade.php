@extends('layouts.app')
@section('title', 'Edit Absensi')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Edit Absensi</h4>
        <a href="{{ route($routePrefix . 'attendances.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route($routePrefix . 'attendances.update', $attendance) }}">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Karyawan</label>
                    <select name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required>
                        @foreach($employees as $e)
                            <option value="{{ $e->id }}" {{ old('employee_id', $attendance->employee_id)==$e->id?'selected':'' }}>{{ $e->full_name }}</option>
                        @endforeach
                    </select>
                    @error('employee_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Tanggal</label>
                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" value="{{ old('date', $attendance->date) }}" required>
                    @error('date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Check In</label>
                    <input type="time" name="check_in" class="form-control @error('check_in') is-invalid @enderror" value="{{ old('check_in', $attendance->check_in) }}">
                    @error('check_in')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Check Out</label>
                    <input type="time" name="check_out" class="form-control @error('check_out') is-invalid @enderror" value="{{ old('check_out', $attendance->check_out) }}">
                    @error('check_out')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                        <option value="present" {{ old('status', $attendance->status)=='present'?'selected':'' }}>Hadir</option>
                        <option value="permit" {{ old('status', $attendance->status)=='permit'?'selected':'' }}>Izin</option>
                        <option value="sick" {{ old('status', $attendance->status)=='sick'?'selected':'' }}>Sakit</option>
                        <option value="absent" {{ old('status', $attendance->status)=='absent'?'selected':'' }}>Tidak Hadir</option>
                    </select>
                    @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Update</button>
                <a href="{{ route($routePrefix . 'attendances.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div></div>
@endsection
