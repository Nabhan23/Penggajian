@extends('layouts.app')
@section('title', 'Detail Notifikasi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-bell me-2"></i>Detail Notifikasi</h4>
    <a href="{{ route('notifications.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
</div>

@php
    $notifConfig = $notification->config;
    $desc = match($notification->type) {
        'leave_applied' => 'Seorang karyawan mengajukan cuti baru',
        'leave_approved' => 'Pengajuan cuti Anda telah disetujui',
        'leave_rejected' => 'Pengajuan cuti Anda ditolak',
        'payroll_paid' => 'Gaji Anda telah dibayarkan',
        'payroll_generated' => 'Penggajian periode baru telah digenerate',
        'attendance_updated' => 'Status absensi Anda telah diperbarui',
        default => '',
    };
    $data = $notification->data ?? [];
@endphp

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <!-- Header -->
        <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-3" style="background:{{ $notifConfig['bg'] }};">
            <div style="width:48px;height:48px;border-radius:50%;background:#fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                <i class="bi {{ $notifConfig['icon'] }}" style="font-size:1.3rem;color:{{ $notifConfig['color'] }};"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold" style="color:#111827;">{{ $notifConfig['title'] }}</h5>
                <p class="mb-0" style="font-size:0.85rem;color:#6b7280;">{{ $desc }}</p>
            </div>
            <div class="ms-auto text-end">
                <div style="font-size:0.78rem;color:#9ca3af;">{{ $notification->created_at->format('d/m/Y H:i') }}</div>
                <div style="font-size:0.72rem;color:#9ca3af;">{{ $notification->created_at->diffForHumans() }}</div>
            </div>
        </div>

        <!-- Detail Content -->
        <div class="row g-3">
            @if($notification->type === 'leave_applied')
                <div class="col-12 col-md-6">
                    <label class="detail-label">Karyawan</label>
                    <div class="detail-value">{{ $data['employee_name'] ?? '-' }}</div>
                </div>
                <div class="col-12 col-md-6">
                    <label class="detail-label">NIK</label>
                    <div class="detail-value">{{ $data['employee_nik'] ?? '-' }}</div>
                </div>
                <div class="col-12 col-md-6">
                    <label class="detail-label">Jenis Cuti</label>
                    <div class="detail-value">
                        @switch($data['type'] ?? '')
                            @case('annual') Cuti Tahunan @break
                            @case('sick') Cuti Sakit @break
                            @case('personal') Cuti Pribadi @break
                            @default {{ $data['type'] ?? '-' }}
                        @endswitch
                    </div>
                </div>
                <div class="col-12 col-md-6">
                    <label class="detail-label">Durasi</label>
                    <div class="detail-value">
                        @php
                            $days = !empty($data['start_date']) && !empty($data['end_date'])
                                ? \Carbon\Carbon::parse($data['start_date'])->diffInDays(\Carbon\Carbon::parse($data['end_date'])) + 1
                                : 0;
                        @endphp
                        {{ $days }} hari ({{ $data['start_date'] ?? '-' }} s/d {{ $data['end_date'] ?? '-' }})
                    </div>
                </div>
                <div class="col-12">
                    <label class="detail-label">Alasan</label>
                    <div class="detail-value">{{ $data['reason'] ?? '-' }}</div>
                </div>
                @if(!empty($data['leave_id']))
                    <div class="col-12">
                        <a href="{{ route(Auth::user()->role->slug . '.leaves.show', $data['leave_id']) }}" class="btn btn-outline-primary btn-sm">
                            <i class="bi bi-eye me-1"></i> Lihat Detail Cuti
                        </a>
                    </div>
                @endif

            @elseif($notification->type === 'leave_approved')
                <div class="col-12">
                    <div class="p-3 rounded-3 text-center" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                        <i class="bi bi-check-circle" style="font-size:2rem;color:#10b981;"></i>
                        <div class="fw-bold mt-2" style="font-size:1.1rem;color:#059669;">Cuti Anda Telah Disetujui ✅</div>
                        <div style="font-size:0.85rem;color:#6b7280;margin-top:4px;">
                            @if(!empty($data['start_date']))
                                Periode: {{ \Carbon\Carbon::parse($data['start_date'])->format('d/m/Y') }}
                                @if(!empty($data['end_date']))
                                    - {{ \Carbon\Carbon::parse($data['end_date'])->format('d/m/Y') }}
                                @endif
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <a href="{{ route('employee.leaves.index') }}" class="btn btn-primary">
                        <i class="bi bi-eye me-1"></i> Lihat Status Cuti
                    </a>
                </div>

            @elseif($notification->type === 'leave_rejected')
                <div class="col-12">
                    <div class="p-3 rounded-3 text-center" style="background:#fef2f2;border:1px solid #fecaca;">
                        <i class="bi bi-x-circle" style="font-size:2rem;color:#ef4444;"></i>
                        <div class="fw-bold mt-2" style="font-size:1.1rem;color:#dc2626;">Cuti Anda Ditolak ❌</div>
                        <div style="font-size:0.85rem;color:#6b7280;margin-top:4px;">
                            @if(!empty($data['start_date']))
                                Periode: {{ \Carbon\Carbon::parse($data['start_date'])->format('d/m/Y') }}
                                @if(!empty($data['end_date']))
                                    - {{ \Carbon\Carbon::parse($data['end_date'])->format('d/m/Y') }}
                                @endif
                            @endif
                        </div>
                        @if(!empty($data['rejection_reason']))
                            <div class="mt-2 p-2 rounded" style="background:#fff;border:1px solid #fecaca;">
                                <strong style="font-size:0.8rem;color:#dc2626;">Alasan Penolakan:</strong>
                                <p class="mb-0 mt-1" style="font-size:0.85rem;color:#4b5563;">{{ $data['rejection_reason'] }}</p>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    <a href="{{ route('employee.leaves.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-1"></i> Ajukan Ulang
                    </a>
                    <a href="{{ route('employee.leaves.index') }}" class="btn btn-outline-secondary ms-2">
                        <i class="bi bi-eye me-1"></i> Riwayat Cuti
                    </a>
                </div>

            @elseif($notification->type === 'payroll_paid')
                <div class="col-12">
                    <div class="p-3 rounded-3 text-center" style="background:#ecfdf5;border:1px solid #a7f3d0;">
                        <i class="bi bi-cash-stack" style="font-size:2rem;color:#059669;"></i>
                        <div class="fw-bold mt-2" style="font-size:1.1rem;color:#059669;">Gaji Periode {{ sprintf('%02d', $data['month'] ?? 1) }}/{{ $data['year'] ?? now()->year }} Telah Dibayar ✅</div>
                        <div style="font-size:0.9rem;color:#4b5563;margin-top:6px;">
                            @if(!empty($data['net_salary']))
                                Nominal: <strong>Rp {{ number_format($data['net_salary'], 0, ',', '.') }}</strong>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <a href="{{ route('employee.salary-slips.index') }}" class="btn btn-primary">
                        <i class="bi bi-receipt me-1"></i> Lihat Slip Gaji
                    </a>
                </div>

            @elseif($notification->type === 'payroll_generated')
                <div class="col-12">
                    <div class="p-3 rounded-3 text-center" style="background:#eef2ff;border:1px solid #c7d2fe;">
                        <i class="bi bi-gear-wide-connected" style="font-size:2rem;color:#4f46e5;"></i>
                        <div class="fw-bold mt-2" style="font-size:1.1rem;color:#4f46e5;">Penggajian {{ sprintf('%02d', $data['month'] ?? 1) }}/{{ $data['year'] ?? now()->year }} Telah Digenerate</div>
                        <div style="font-size:0.85rem;color:#6b7280;margin-top:4px;">
                            Oleh: {{ $data['generated_by'] ?? 'Admin' }}
                            @if(!empty($data['employee_count']))
                                &middot; {{ $data['employee_count'] }} karyawan
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-12">
                    <a href="{{ route(Auth::user()->role->slug . '.payrolls.index', ['month' => $data['month'] ?? 1, 'year' => $data['year'] ?? now()->year]) }}" class="btn btn-primary">
                        <i class="bi bi-eye me-1"></i> Lihat Penggajian
                    </a>
                </div>

            @elseif($notification->type === 'attendance_updated')
                <div class="col-12">
                    <div class="p-3 rounded-3 text-center" style="background:#fffbeb;border:1px solid #fde68a;">
                        <i class="bi bi-calendar-check" style="font-size:2rem;color:#d97706;"></i>
                        <div class="fw-bold mt-2" style="font-size:1.1rem;color:#b45309;">Absensi Diperbarui 📋</div>
                        <div style="font-size:0.85rem;color:#6b7280;margin-top:4px;">
                            Tanggal: <strong>{{ $data['date'] ?? '-' }}</strong>
                            &middot; Status: <strong>{{ $data['status_label'] ?? $data['status'] ?? '-' }}</strong>
                        </div>
                        @if(!empty($data['action']))
                            <div style="font-size:0.8rem;color:#9ca3af;margin-top:4px;">
                                Absensi {{ $data['action'] }} oleh HRD
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-12">
                    <a href="{{ route('employee.attendances.index', ['date' => $data['date_raw'] ?? '']) }}" class="btn btn-primary">
                        <i class="bi bi-eye me-1"></i> Lihat Absensi
                    </a>
                </div>
            @endif
        </div>

        <!-- Footer Actions -->
        <hr class="my-3">
        <div class="d-flex justify-content-between align-items-center">
            <small class="text-muted">
                @if($notification->read_at)
                    Dibaca {{ $notification->read_at->diffForHumans() }}
                @else
                    Belum dibaca
                @endif
            </small>
            <div class="d-flex gap-2">
                <form method="POST" action="{{ route('notifications.destroy', $notification) }}" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Notifikasi', 'Hapus notifikasi ini?', 'Ya, Hapus!', '#ef4444')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash3 me-1"></i> Hapus</button>
                </form>
                @if($notification->link)
                    <a href="{{ $notification->link }}" class="btn btn-primary btn-sm"><i class="bi bi-box-arrow-up-right me-1"></i> Ke Halaman Terkait</a>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.detail-label {
    display: block;
    font-size: 0.78rem;
    font-weight: 600;
    color: #6b7280;
    text-transform: uppercase;
    letter-spacing: 0.3px;
    margin-bottom: 4px;
}
.detail-value {
    font-size: 0.9rem;
    color: #111827;
    padding: 8px 12px;
    background: #f9fafb;
    border-radius: 8px;
    border: 1px solid #f0f0f0;
}
</style>
@endsection
