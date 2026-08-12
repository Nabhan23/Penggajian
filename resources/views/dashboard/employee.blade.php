@extends('layouts.app')
@section('title', 'Dashboard Karyawan')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fw-bold mb-1">Dashboard Karyawan</h4>
        <p class="text-muted mb-0" style="font-size:0.85rem;">
            Selamat datang, <strong>{{ $employee?->full_name ?? Auth::user()->name }}</strong>
        </p>
    </div>
</div>

@if(!$employee)
    <div class="alert alert-warning d-flex align-items-center gap-2">
        <i class="bi bi-exclamation-triangle fs-5"></i>
        <span>Data karyawan Anda belum terdaftar. Silakan hubungi admin/HRD untuk mendaftarkan akun Anda.</span>
    </div>
@else

<!-- ==================== STAT CARDS ==================== -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $attendanceThisMonth }}</div>
                    <div class="stat-label">Hadir Bulan Ini</div>
                </div>
                <div class="stat-icon-wrap bg-primary bg-opacity-10 text-primary"><i class="bi bi-calendar-check"></i></div>
            </div>
            <div class="stat-footer">{{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $employee->department->name ?? '-' }}</div>
                    <div class="stat-label">Departemen</div>
                </div>
                <div class="stat-icon-wrap bg-success bg-opacity-10 text-success"><i class="bi bi-building"></i></div>
            </div>
            <div class="stat-footer">{{ $employee->position->name ?? '-' }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $lastSalary ? 'Rp ' . number_format($lastSalary->net_salary, 0, ',', '.') : '-' }}</div>
                    <div class="stat-label">Gaji Terakhir</div>
                </div>
                <div class="stat-icon-wrap bg-warning bg-opacity-10 text-warning"><i class="bi bi-cash-stack"></i></div>
            </div>
            <div class="stat-footer">{{ $lastSalary ? sprintf('%02d', $lastSalary->month) . '/' . $lastSalary->year : '-' }}</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="stat-value">{{ $employee->base_salary ? 'Rp ' . number_format($employee->base_salary, 0, ',', '.') : '-' }}</div>
                    <div class="stat-label">Gaji Pokok</div>
                </div>
                <div class="stat-icon-wrap bg-info bg-opacity-10 text-info"><i class="bi bi-currency-dollar"></i></div>
            </div>
            <div class="stat-footer">NIK: {{ $employee->nik }}</div>
        </div>
    </div>
</div>

<!-- ==================== CHARTS ROW ==================== -->
<div class="row g-3 mb-4">
    <div class="col-md-7">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Riwayat Absensi 6 Bulan</h6></div>
            <div class="card-body">
                <canvas id="attendanceChart" height="130"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-graph-up text-success me-2"></i>Riwayat Gaji</h6></div>
            <div class="card-body">
                <canvas id="salaryChart" height="130"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- ==================== ATTENDANCE BREAKDOWN + RECENT SLIP ==================== -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart text-info me-2"></i>Rincian Absensi {{ now()->translatedFormat('F') }}</h6></div>
            <div class="card-body d-flex align-items-center justify-content-center" style="min-height:200px;">
                @php
                    $breakdown = $attendanceBreakdown;
                    $totalDays = array_sum($breakdown->toArray() ?: [0]);
                @endphp
                @if($totalDays > 0)
                    <canvas id="attendanceBreakdownChart" height="150"></canvas>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        <span>Belum ada data absensi bulan ini</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white"><h6 class="mb-0 fw-bold"><i class="bi bi-receipt me-2"></i>Slip Gaji Terbaru</h6></div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center text-center" style="min-height:200px;">
                @if($recentSlip)
                    <div class="mb-2">
                        <span class="badge bg-success bg-opacity-10 text-success px-3 py-2" style="font-size:0.9rem;">
                            <i class="bi bi-check-circle me-1"></i> LUNAS
                        </span>
                    </div>
                    <div class="fw-bold fs-5 mb-1" style="color:#1a1a2e;">
                        Rp {{ number_format($recentSlip->payroll->net_salary ?? 0, 0, ',', '.') }}
                    </div>
                    <div style="font-size:0.8rem;color:#6b7280;">
                        {{ $recentSlip->payroll ? sprintf('%02d', $recentSlip->payroll->month) . '/' . $recentSlip->payroll->year : '-' }}
                    </div>
                    <a href="{{ route('employee.salary-slips.show', $recentSlip) }}" class="btn btn-sm btn-outline-primary mt-3">
                        <i class="bi bi-eye me-1"></i> Lihat Slip
                    </a>
                @else
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-receipt-cutoff fs-1 d-block mb-2"></i>
                        <span>Belum ada slip gaji</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endif
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    @if($employee)
    const colors = {
        primary: '#4f46e5', success: '#10b981', warning: '#f59e0b',
        danger: '#ef4444', info: '#06b6d4', purple: '#8b5cf6', gray: '#6b7280'
    };

    // ===== 1. ATTENDANCE HISTORY (Stacked Bar) =====
    const attLabels = @json($attendanceHistory->pluck('month'));
    const presentData = @json($attendanceHistory->pluck('present'));
    const sickData = @json($attendanceHistory->pluck('sick'));
    const permitData = @json($attendanceHistory->pluck('permit'));
    const absentData = @json($attendanceHistory->pluck('absent'));

    new Chart(document.getElementById('attendanceChart'), {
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

    // ===== 2. SALARY HISTORY (Line) =====
    const salaryLabels = @json($salaryHistory->pluck('label'));
    const salaryAmounts = @json($salaryHistory->pluck('amount'));

    new Chart(document.getElementById('salaryChart'), {
        type: 'line',
        data: {
            labels: salaryLabels,
            datasets: [{
                label: 'Gaji Bersih',
                data: salaryAmounts,
                borderColor: colors.success,
                backgroundColor: 'rgba(16,185,129,0.1)',
                fill: true,
                tension: 0.4,
                pointBackgroundColor: colors.success,
                pointRadius: 5,
                pointHoverRadius: 7,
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
                    beginAtZero: false,
                    ticks: {
                        callback: function(v) { return 'Rp' + (v / 1000000).toFixed(1) + 'jt'; }
                    },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: { grid: { display: false } }
            }
        }
    });

    // ===== 3. ATTENDANCE BREAKDOWN (Pie) =====
    const breakdown = @json($attendanceBreakdown);
    const totalDays = Object.values(breakdown).reduce((a, b) => a + b, 0);
    if (totalDays > 0) {
        const bLabels = { present: 'Hadir', sick: 'Sakit', permit: 'Izin', absent: 'Alpha' };
        const bColors = [colors.success, colors.danger, colors.warning, colors.gray];
        const bData = Object.keys(bLabels).map(k => breakdown[k] || 0);

        new Chart(document.getElementById('attendanceBreakdownChart'), {
            type: 'doughnut',
            data: {
                labels: Object.values(bLabels),
                datasets: [{ data: bData, backgroundColor: bColors, borderWidth: 0 }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '60%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: { padding: 12, usePointStyle: true, font: { size: 10 } }
                    }
                }
            }
        });
    }
    @endif
});
</script>
@endsection
