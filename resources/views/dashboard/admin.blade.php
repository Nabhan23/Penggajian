@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Admin</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">Overview sistem penggajian {{ now()->translatedFormat('d F Y') }}</p>
    </div>
</div>

<!-- ==================== STAT CARDS ==================== -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $totalEmployees }}</div>
                    <div class="stat-label">Karyawan Aktif</div>
                </div>
                <div class="stat-icon-wrap bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></div>
            </div>
            <div class="stat-footer">
                <span class="text-success fw-semibold">{{ $activeCount }}</span> aktif
                &middot; <span class="text-secondary">{{ $inactiveCount }}</span> nonaktif
                &middot; <span class="text-danger">{{ $resignedCount }}</span> resign
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $totalDepartments }}</div>
                    <div class="stat-label">Departemen</div>
                </div>
                <div class="stat-icon-wrap bg-success bg-opacity-10 text-success"><i class="bi bi-building"></i></div>
            </div>
            <div class="stat-footer">{{ $employeesByDept->count() }} departemen dengan karyawan aktif</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $totalAttendanceToday }}</div>
                    <div class="stat-label">Absensi Hari Ini</div>
                </div>
                <div class="stat-icon-wrap bg-warning bg-opacity-10 text-warning"><i class="bi bi-calendar-check"></i></div>
            </div>
            <div class="stat-footer">
                <span class="text-success fw-semibold">{{ $attendanceToday['present'] ?? 0 }}</span> hadir
                &middot; <span class="text-danger">{{ $attendanceToday['sick'] ?? 0 }}</span> sakit
                &middot; <span class="text-secondary">{{ $attendanceToday['absent'] ?? 0 }}</span> alpha
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">Rp {{ number_format($totalPayrollThisMonth, 0, ',', '.') }}</div>
                    <div class="stat-label">Total Payroll {{ now()->translatedFormat('F') }}</div>
                </div>
                <div class="stat-icon-wrap bg-info bg-opacity-10 text-info"><i class="bi bi-cash-stack"></i></div>
            </div>
            <div class="stat-footer">Periode {{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
</div>

<!-- ==================== CHARTS ROW 1 ==================== -->
<div class="row g-3 mb-4">
    <div class="col-md-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Trend Penggajian 6 Bulan</h6>
            </div>
            <div class="card-body">
                <canvas id="payrollTrendChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart text-warning me-2"></i>Absensi Hari Ini</h6></div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <canvas id="attendancePieChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ==================== CHARTS ROW 2 ==================== -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart text-success me-2"></i>Karyawan per Departemen</h6></div>
            <div class="card-body">
                <canvas id="deptChart" height="120"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-activity text-info me-2"></i>Trend Kehadiran 6 Bulan</h6></div>
            <div class="card-body">
                <canvas id="attendanceTrendChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ==================== RECENT PAYROLLS ==================== -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="bi bi-receipt me-2"></i>Penggajian Terbaru</h6>
        <a href="{{ route('admin.payrolls.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Karyawan</th><th>Departemen</th><th>Periode</th><th>Gaji Bersih</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse($recentPayrolls as $p)
                        <tr>
                            <td><div class="fw-semibold">{{ $p->employee->full_name ?? '-' }}</div></td>
                            <td>{{ $p->department->name ?? '-' }}</td>
                            <td>{{ sprintf('%02d', $p->month) }}/{{ $p->year }}</td>
                            <td>Rp {{ number_format($p->net_salary, 0, ',', '.') }}</td>
                            <td><span class="badge badge-status bg-{{ $p->status == 'paid' ? 'success' : 'warning' }}">{{ ucfirst($p->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data penggajian</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // ===== COLOR PALETTE =====
    const colors = {
        primary: '#4f46e5', success: '#10b981', warning: '#f59e0b',
        danger: '#ef4444', info: '#06b6d4', purple: '#8b5cf6',
        gray: '#6b7280'
    };

    // ===== 1. PAYROLL TREND (Bar Chart) =====
    new Chart(document.getElementById('payrollTrendChart'), {
        type: 'bar',
        data: {
            labels: @json($payrollTrend->pluck('month')),
            datasets: [{
                label: 'Total Penggajian',
                data: @json($payrollTrend->pluck('total')),
                backgroundColor: 'rgba(79,70,229,0.7)',
                borderColor: colors.primary,
                borderWidth: 2,
                borderRadius: 6,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function(ctx) { return 'Rp ' + Number(ctx.raw).toLocaleString('id-ID'); }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(v) { return 'Rp' + (v / 1000000).toFixed(0) + 'jt'; }
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // ===== 2. ATTENDANCE PIE (Today) =====
    const attToday = @json($attendanceToday);
    const attLabels = { present: 'Hadir', sick: 'Sakit', permit: 'Izin', absent: 'Alpha' };
    const attColors = [colors.success, colors.danger, colors.warning, colors.gray];
    const attData = Object.keys(attLabels).map(k => attToday[k] || 0);
    const attLabelsFinal = Object.values(attLabels);

    new Chart(document.getElementById('attendancePieChart'), {
        type: 'doughnut',
        data: {
            labels: attLabelsFinal,
            datasets: [{
                data: attData,
                backgroundColor: attColors,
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
                    labels: { padding: 12, usePointStyle: true, font: { size: 11 } }
                }
            }
        }
    });

    // ===== 3. DEPARTMENT BAR =====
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

    // ===== 4. ATTENDANCE TREND (Line) =====
    const attTrendLabels = @json($attendanceTrend->pluck('month'));
    const attTrendPresent = @json($attendanceTrend->pluck('present'));
    const attTrendAbsent = @json($attendanceTrend->pluck('absent'));

    new Chart(document.getElementById('attendanceTrendChart'), {
        type: 'line',
        data: {
            labels: attTrendLabels,
            datasets: [
                {
                    label: 'Hadir',
                    data: attTrendPresent,
                    borderColor: colors.success,
                    backgroundColor: 'rgba(16,185,129,0.1)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: colors.success,
                    pointRadius: 4,
                },
                {
                    label: 'Alpha',
                    data: attTrendAbsent,
                    borderColor: colors.danger,
                    backgroundColor: 'rgba(239,68,68,0.05)',
                    fill: true,
                    tension: 0.4,
                    pointBackgroundColor: colors.danger,
                    pointRadius: 4,
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'top',
                    labels: { usePointStyle: true, font: { size: 11 } }
                }
            },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 }, grid: { color: 'rgba(0,0,0,0.05)' } },
                x: { grid: { display: false } }
            },
            interaction: { intersect: false, mode: 'index' }
        }
    });
});
</script>
@endsection
