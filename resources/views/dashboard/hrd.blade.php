@extends('layouts.app')
@section('title', 'Dashboard HRD')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard HRD</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('l, d F Y') }}
            &middot; <span class="text-primary fw-semibold">{{ $totalActiveEmployees }} karyawan aktif</span>
        </p>
    </div>
</div>

<!-- ==================== STAT CARDS ==================== -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $totalActiveEmployees }}</div>
                    <div class="stat-label">Karyawan Aktif</div>
                </div>
                <div class="stat-icon-wrap bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></div>
            </div>
            <div class="stat-footer">
                <span class="text-success fw-semibold">{{ $activeCount }}</span> aktif
                &middot; <span class="text-secondary">{{ $inactiveCount }}</span> nonaktif
                &middot; <span class="text-danger">{{ $resignedCount }}</span> resign
                &middot; <span class="fw-semibold">{{ $positionCount }}</span> jabatan
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $totalLeavePending }}</div>
                    <div class="stat-label">Cuti Perlu Disetujui</div>
                </div>
                <div class="stat-icon-wrap bg-warning bg-opacity-10 text-warning"><i class="bi bi-clock-history"></i></div>
            </div>
            <div class="stat-footer">
                @if($totalLeavePending > 0)
                    <span class="text-warning fw-semibold">{{ $totalLeavePending }} pengajuan</span> menunggu persetujuan
                @else
                    Tidak ada pengajuan pending
                @endif
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $totalAttendanceToday }}</div>
                    <div class="stat-label">Absensi Hari Ini</div>
                </div>
                <div class="stat-icon-wrap bg-success bg-opacity-10 text-success"><i class="bi bi-calendar-check"></i></div>
            </div>
            <div class="stat-footer">
                <span class="text-success fw-semibold">{{ $attendanceToday['present'] ?? 0 }}</span> hadir
                &middot; <span class="text-danger">{{ $attendanceToday['sick'] ?? 0 }}</span> sakit
                &middot; <span class="text-warning">{{ $attendanceToday['permit'] ?? 0 }}</span> izin
                &middot; <span class="text-secondary">{{ $attendanceToday['absent'] ?? 0 }}</span> alpha
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $newHiresThisMonth }}</div>
                    <div class="stat-label">Karyawan Baru Bulan Ini</div>
                </div>
                <div class="stat-icon-wrap bg-info bg-opacity-10 text-info"><i class="bi bi-person-plus"></i></div>
            </div>
            <div class="stat-footer">
                Dari total <span class="fw-semibold">{{ $totalAllEmployees }}</span> seluruh karyawan
            </div>
        </div>
    </div>
</div>

<!-- ==================== QUICK ACTIONS ==================== -->
<div class="row g-2 mb-4">
    <div class="col-6 col-md-3">
        <a href="{{ route('hrd.attendances.create') }}" class="btn btn-outline-primary w-100 d-flex align-items-center gap-2 justify-content-center" style="min-height:44px;border-radius:12px;">
            <i class="bi bi-plus-circle fs-5"></i>
            <span class="fw-semibold">Input Absensi</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('hrd.employees.create') }}" class="btn btn-outline-success w-100 d-flex align-items-center gap-2 justify-content-center" style="min-height:44px;border-radius:12px;">
            <i class="bi bi-person-plus fs-5"></i>
            <span class="fw-semibold">Tambah Karyawan</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('hrd.leaves.index', ['status' => 'pending']) }}" class="btn btn-outline-warning w-100 d-flex align-items-center gap-2 justify-content-center" style="min-height:44px;border-radius:12px;">
            <i class="bi bi-check2-square fs-5"></i>
            <span class="fw-semibold">Approve Cuti</span>
        </a>
    </div>
    <div class="col-6 col-md-3">
        <a href="{{ route('hrd.reports.index') }}" class="btn btn-outline-info w-100 d-flex align-items-center gap-2 justify-content-center" style="min-height:44px;border-radius:12px;">
            <i class="bi bi-bar-chart fs-5"></i>
            <span class="fw-semibold">Lihat Laporan</span>
        </a>
    </div>
</div>

<!-- ==================== CHARTS ROW 1 ==================== -->
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-steps text-primary me-2"></i>Karyawan per Departemen</h6></div>
            <div class="card-body">
                <canvas id="deptChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart text-purple me-2"></i>Status & Gender Karyawan</h6></div>
            <div class="card-body">
                <div class="row h-100">
                    <div class="col-6 d-flex align-items-center justify-content-center">
                        <canvas id="statusChart" height="120"></canvas>
                    </div>
                    <div class="col-6 d-flex align-items-center justify-content-center">
                        <canvas id="genderChart" height="120"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- ==================== CHARTS ROW 2 ==================== -->
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-activity text-success me-2"></i>Trend Absensi 6 Bulan</h6></div>
            <div class="card-body">
                <canvas id="attendanceTrendChart" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart text-warning me-2"></i>Pengajuan Cuti per Status</h6></div>
            <div class="card-body">
                <canvas id="leaveChart" height="110"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ==================== BOTTOM ROW: RECENT LEAVES + NEW EMPLOYEES ==================== -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-file-text me-2"></i>Pengajuan Cuti Terbaru</h6>
                <a href="{{ route('hrd.leaves.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>Karyawan</th><th>Alasan</th><th>Tanggal</th><th>Durasi</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($recentLeaves as $l)
                                <tr>
                                    <td><div class="fw-semibold">{{ $l->employee->full_name ?? '-' }}</div></td>
                                    <td class="text-truncate" style="max-width:120px;">{{ \Illuminate\Support\Str::limit($l->reason ?? '-', 25) }}</td>
                                    <td>{{ $l->start_date ? \Carbon\Carbon::parse($l->start_date)->format('d/m') : '-' }}</td>
                                    <td>{{ $l->start_date && $l->end_date ? \Carbon\Carbon::parse($l->start_date)->diffInDays(\Carbon\Carbon::parse($l->end_date)) + 1 : '-' }} hari</td>
                                    <td>
                                        @php
                                            $statusColor = match($l->status) { 'approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger', default => 'secondary' };
                                            $statusLabel = match($l->status) { 'approved' => 'Disetujui', 'pending' => 'Pending', 'rejected' => 'Ditolak', default => $l->status };
                                        @endphp
                                        <span class="badge badge-status bg-{{ $statusColor }}">{{ $statusLabel }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada pengajuan cuti</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-person-plus me-2"></i>Karyawan Baru Terdaftar</h6>
                <a href="{{ route('hrd.employees.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>NIK</th><th>Nama</th><th>Departemen</th><th>Jabatan</th><th>Tgl Masuk</th></tr></thead>
                        <tbody>
                            @forelse($newEmployees as $e)
                                <tr>
                                    <td><span class="badge bg-secondary bg-opacity-10 text-secondary" style="font-size:0.72rem;">{{ $e->nik }}</span></td>
                                    <td><div class="fw-semibold">{{ $e->full_name }}</div></td>
                                    <td>{{ $e->department->name ?? '-' }}</td>
                                    <td>{{ $e->position->name ?? '-' }}</td>
                                    <td>{{ $e->hire_date ? \Carbon\Carbon::parse($e->hire_date)->format('d/m/Y') : '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data karyawan</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    const colors = {
        primary: '#4f46e5', success: '#10b981', warning: '#f59e0b',
        danger: '#ef4444', info: '#06b6d4', purple: '#8b5cf6', gray: '#6b7280',
        pink: '#ec4899', orange: '#f97316'
    };

    // ===== 1. DEPARTMENT BAR (Horizontal) =====
    const deptLabels = @json($employeesByDept->pluck('label'));
    const deptCounts = @json($employeesByDept->pluck('count'));

    new Chart(document.getElementById('deptChart'), {
        type: 'bar',
        data: {
            labels: deptLabels,
            datasets: [{
                label: 'Karyawan',
                data: deptCounts,
                backgroundColor: [
                    'rgba(79,70,229,0.7)', 'rgba(16,185,129,0.7)',
                    'rgba(245,158,11,0.7)', 'rgba(239,68,68,0.7)',
                    'rgba(6,182,212,0.7)', 'rgba(139,92,246,0.7)',
                ],
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            indexAxis: 'y',
            plugins: { legend: { display: false } },
            scales: {
                x: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.05)' } },
                y: { grid: { display: false } }
            }
        }
    });

    // ===== 2. EMPLOYEE STATUS DOUGHNUT =====
    new Chart(document.getElementById('statusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Nonaktif', 'Resign'],
            datasets: [{
                data: [{{ $activeCount }}, {{ $inactiveCount }}, {{ $resignedCount }}],
                backgroundColor: [colors.success, colors.gray, colors.danger],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 8, usePointStyle: true, font: { size: 9 } }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                            return ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                        }
                    }
                }
            }
        }
    });

    // ===== 3. GENDER DOUGHNUT =====
    new Chart(document.getElementById('genderChart'), {
        type: 'doughnut',
        data: {
            labels: ['Laki-laki', 'Perempuan'],
            datasets: [{
                data: [{{ $genderMale }}, {{ $genderFemale }}],
                backgroundColor: [colors.primary, colors.pink],
                borderWidth: 0,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            cutout: '65%',
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: { padding: 8, usePointStyle: true, font: { size: 9 } }
                },
                tooltip: {
                    callbacks: {
                        label: function(ctx) {
                            const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                            const pct = total > 0 ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                            return ctx.label + ': ' + ctx.raw + ' (' + pct + '%)';
                        }
                    }
                }
            }
        }
    });

    // ===== 4. ATTENDANCE TREND (Stacked Bar) =====
    const attLabels = @json($attendanceTrend->pluck('month'));
    const presentData = @json($attendanceTrend->pluck('present'));
    const sickData = @json($attendanceTrend->pluck('sick'));
    const permitData = @json($attendanceTrend->pluck('permit'));
    const absentData = @json($attendanceTrend->pluck('absent'));

    new Chart(document.getElementById('attendanceTrendChart'), {
        type: 'bar',
        data: {
            labels: attLabels,
            datasets: [
                { label: 'Hadir', data: presentData, backgroundColor: colors.success, borderRadius: 2 },
                { label: 'Sakit', data: sickData, backgroundColor: colors.danger, borderRadius: 2 },
                { label: 'Izin', data: permitData, backgroundColor: colors.warning, borderRadius: 2 },
                { label: 'Alpha', data: absentData, backgroundColor: colors.gray, borderRadius: 2 },
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { usePointStyle: true, font: { size: 10 }, padding: 12 }
                }
            },
            scales: {
                x: { stacked: true, grid: { display: false } },
                y: { stacked: true, beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.05)' } }
            }
        }
    });

    // ===== 5. LEAVE BY STATUS =====
    const leaveData = @json($leaveByStatus);
    const leaveLabels = { pending: 'Pending', approved: 'Disetujui', rejected: 'Ditolak' };
    const leaveColorsMap = { pending: colors.warning, approved: colors.success, rejected: colors.danger };
    const leaveKeys = Object.keys(leaveLabels);
    const leaveValues = leaveKeys.map(k => leaveData[k] || 0);
    const leaveBgColors = leaveKeys.map(k => leaveColorsMap[k]);

    new Chart(document.getElementById('leaveChart'), {
        type: 'bar',
        data: {
            labels: Object.values(leaveLabels),
            datasets: [{
                label: 'Jumlah',
                data: leaveValues,
                backgroundColor: leaveBgColors,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            }
        }
    });
});
</script>
@endsection
