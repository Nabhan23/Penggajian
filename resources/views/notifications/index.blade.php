@extends('layouts.app')
@section('title', 'Riwayat Notifikasi')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0"><i class="bi bi-bell me-2"></i>Riwayat Notifikasi</h4>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <!-- Filter -->
        <form method="GET" action="{{ route('notifications.index') }}" class="row g-2 mb-3">
            <div class="col-md-3">
                <select name="type" class="form-select">
                    <option value="">Semua Jenis</option>
                    <option value="leave_applied" {{ request('type')=='leave_applied'?'selected':'' }}>Cuti Baru</option>
                    <option value="leave_approved" {{ request('type')=='leave_approved'?'selected':'' }}>Cuti Disetujui</option>
                    <option value="leave_rejected" {{ request('type')=='leave_rejected'?'selected':'' }}>Cuti Ditolak</option>
                    <option value="payroll_paid" {{ request('type')=='payroll_paid'?'selected':'' }}>Gaji Dibayar</option>
                    <option value="payroll_generated" {{ request('type')=='payroll_generated'?'selected':'' }}>Penggajian Digenerate</option>
                    <option value="attendance_updated" {{ request('type')=='attendance_updated'?'selected':'' }}>Absensi Diperbarui</option>
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="unread" {{ request('status')=='unread'?'selected':'' }}>Belum Dibaca</option>
                    <option value="read" {{ request('status')=='read'?'selected':'' }}>Sudah Dibaca</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Filter</button>
            </div>
            <div class="col-md-2">
                <form method="POST" action="{{ route('notifications.read-all') }}" class="d-inline w-100">
                    @csrf
                    <button type="submit" class="btn btn-outline-primary w-100"><i class="bi bi-check2-all me-1"></i> Tandai Dibaca</button>
                </form>
            </div>
            <div class="col-md-2">
                <form method="POST" action="{{ route('notifications.cleanup') }}" class="d-inline w-100" onsubmit="return confirmAction(this, 'Hapus Notifikasi Lama', 'Hapus semua notifikasi yang sudah dibaca lebih dari 7 hari?', 'Ya, Hapus!', '#ef4444')">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger w-100"><i class="bi bi-trash3 me-1"></i> Hapus Lama</button>
                </form>
            </div>
        </form>

        <!-- Notification List -->
        @forelse($notifications as $n)
            @php
                $notifConfig = $n->config;
                $isUnread = is_null($n->read_at);
            @endphp
            <div class="notif-row {{ $isUnread ? 'unread' : '' }}">
                <div class="d-flex align-items-stretch">
                    <a href="{{ route('notifications.show', $n) }}" class="flex-grow-1 text-decoration-none notif-link">
                        <div class="d-flex align-items-center gap-3 w-100 p-0" style="cursor:pointer;">
                            <div class="flex-shrink-0">
                                <div class="notif-icon" style="width:40px;height:40px;border-radius:50%;background:{{ $notifConfig['bg'] }};display:flex;align-items:center;justify-content:center;">
                                    <i class="bi {{ $notifConfig['icon'] }}" style="font-size:1.1rem;color:{{ $notifConfig['color'] }};"></i>
                                </div>
                            </div>
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <span class="fw-semibold" style="font-size:0.9rem;color:#111827;">{{ $notifConfig['title'] }}</span>
                                        @if($isUnread)
                                            <span class="badge bg-primary ms-2" style="font-size:0.6rem;">Baru</span>
                                        @endif
                                    </div>
                                    <small class="text-muted" style="font-size:0.75rem;white-space:nowrap;margin-left:12px;">{{ $n->created_at->diffForHumans() }}</small>
                                </div>
                                <div style="font-size:0.82rem;color:#6b7280;margin-top:2px;">{{ $notifConfig['text'] }}</div>
                                <div class="d-flex gap-2 mt-1">
                                    <small style="font-size:0.7rem;color:#9ca3af;">{{ $n->created_at->format('d/m/Y H:i') }}</small>
                                    @if(!$isUnread)
                                        <small style="font-size:0.7rem;color:#9ca3af;">
                                            &middot; Dibaca {{ $n->read_at->diffForHumans() }}
                                        </small>
                                    @endif
                                </div>
                            </div>
                            <div class="flex-shrink-0 d-none d-md-block">
                                <i class="bi bi-chevron-right" style="font-size:0.75rem;color:#d1d5db;"></i>
                            </div>
                        </div>
                    </a>
                    <div class="notif-actions d-flex align-items-center px-2">
                        <form method="POST" action="{{ route('notifications.destroy', $n) }}" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Notifikasi', 'Hapus notifikasi ini?', 'Ya, Hapus!', '#ef4444')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-link text-muted p-1" title="Hapus" style="font-size:0.85rem;text-decoration:none;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#9ca3af'">
                                <i class="bi bi-x-lg"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-5">
                <i class="bi bi-bell-slash" style="font-size:3rem;color:#d1d5db;"></i>
                <div style="font-size:0.9rem;color:#9ca3af;margin-top:8px;">Belum ada notifikasi</div>
            </div>
        @endforelse

        <!-- Pagination -->
        <div class="mt-3">
            {{ $notifications->links() }}
        </div>
    </div>
</div>

<style>
.notif-row {
    border-bottom: 1px solid #f0f0f0;
    transition: background-color 0.15s ease;
}
.notif-row:last-child {
    border-bottom: none;
}
.notif-row:hover {
    background-color: #f9fafb;
}
.notif-row.unread {
    background-color: #f0f7ff;
    border-left: 3px solid #4f46e5;
    margin-left: -1px;
}
.notif-row.unread:hover {
    background-color: #e8f1ff;
}
.notif-link {
    padding: 14px 16px !important;
    color: inherit !important;
}
.notif-link:hover .bi-chevron-right {
    color: #4f46e5 !important;
}
</style>
@endsection
