@extends('layouts.app')
@section('title', 'Detail Cuti')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Detail Cuti</h4>
        <a href="{{ route($routePrefix . 'leaves.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6"><strong>Karyawan:</strong> {{ $leave->employee->full_name ?? '-' }}</div>
            <div class="col-12 col-md-6"><strong>Jenis:</strong> {{ ucfirst($leave->type ?? '-') }}</div>
            <div class="col-12 col-md-6"><strong>Dari:</strong> {{ $leave->start_date }}</div>
            <div class="col-12 col-md-6"><strong>Sampai:</strong> {{ $leave->end_date }}</div>
            <div class="col-12 col-md-6"><strong>Status:</strong> <span class="badge bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($leave->status) }}</span></div>
            <div class="col-12"><strong>Alasan:</strong> {{ $leave->reason }}</div>
            @if($leave->attachment)
                <div class="col-12">
                    <strong>Lampiran:</strong>
                    <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank" class="btn btn-sm btn-outline-primary ms-2">
                        <i class="bi bi-paperclip me-1"></i> Lihat Lampiran
                    </a>
                    <span class="small text-muted ms-2">({{ pathinfo($leave->attachment, PATHINFO_EXTENSION) }})</span>
                </div>
            @endif
            @if($leave->rejection_reason)
                <div class="col-12"><strong>Alasan Penolakan:</strong> {{ $leave->rejection_reason }}</div>
            @endif
        </div>
    </div></div>
@endsection
