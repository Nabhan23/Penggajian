@extends('layouts.app')
@section('title', 'Riwayat Absensi - ' . $employee->full_name)
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-0">
                <a href="{{ route($routePrefix . 'employees.show', $employee) }}" class="text-decoration-none text-success">
                    <i class="bi bi-person-circle me-1"></i>{{ $employee->full_name }}
                </a>
            </h4>
            <small class="text-muted">
                {{ $employee->department->name ?? '-' }} &middot; {{ $employee->position->name ?? '-' }}
                &middot; NIK: {{ $employee->nik }}
            </small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route($routePrefix . 'attendances.index', ['employee_id' => $employee->id]) }}" class="btn btn-outline-primary">
                <i class="bi bi-table me-1"></i> Semua Absensi
            </a>
            <a href="{{ route($routePrefix . 'employees.show', $employee) }}" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
        </div>
    </div>

    <!-- Filter Bulan/Tahun -->
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body py-2">
            <form method="GET" action="{{ route($routePrefix . 'attendances.employee-history', $employee) }}" class="row g-2 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small mb-1">Bulan</label>
                    <select name="month" class="form-select form-select-sm">
                        <option value="">Semua Bulan</option>
                        @foreach($months as $val => $label)
                            <option value="{{ $val }}" {{ request('month') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small mb-1">Tahun</label>
                    <select name="year" class="form-select form-select-sm">
                        @foreach($years as $y)
                            <option value="{{ $y }}" {{ (request('year') ?: date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-search me-1"></i> Filter</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route($routePrefix . 'attendances.employee-history', $employee) }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle me-1"></i> Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-2 g-md-3 mb-3">
        <div class="col-6 col-md">
            <div class="stat-card text-center">
                <div class="stat-value text-primary">{{ $summary->total ?? 0 }}</div>
                <div class="stat-label">Total Hari</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card text-center">
                <div class="stat-value text-success">{{ $summary->total_present ?? 0 }}</div>
                <div class="stat-label">Hadir</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card text-center">
                <div class="stat-value text-warning">{{ $summary->total_permit ?? 0 }}</div>
                <div class="stat-label">Izin</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card text-center">
                <div class="stat-value text-danger">{{ $summary->total_sick ?? 0 }}</div>
                <div class="stat-label">Sakit</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card text-center">
                <div class="stat-value text-secondary">{{ $summary->total_absent ?? 0 }}</div>
                <div class="stat-label">Alpha</div>
            </div>
        </div>
        <div class="col-6 col-md">
            <div class="stat-card text-center">
                <div class="stat-value text-warning">{{ $summary->total_late ?? 0 }}</div>
                <div class="stat-label">Terlambat</div>
            </div>
        </div>
    </div>

    <!-- Ringkasan Cuti & Izin -->
    <div class="row g-3 mb-3">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-calendar-event text-warning me-2"></i>Ringkasan Cuti & Izin</h6>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-6">
                            <div class="stat-card text-center py-2">
                                <div class="stat-value text-info">{{ $annualTotal ?? 12 }}</div>
                                <div class="stat-label">Jatah Cuti</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-card text-center py-2">
                                <div class="stat-value text-success">{{ $annualRemaining }}</div>
                                <div class="stat-label">Sisa Cuti</div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="d-flex justify-content-between small mb-1">
                            <span>Penggunaan Cuti</span>
                            <span class="fw-bold">{{ $annualUsed }} / {{ $annualTotal }} hari</span>
                        </div>
                        <div class="progress" style="height:8px; border-radius:4px;">
                            @php $pct = $annualTotal > 0 ? min(100, round(($annualUsed / $annualTotal) * 100)) : 0; @endphp
                            <div class="progress-bar bg-warning" role="progressbar" style="width:{{ $pct }}%" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                    <hr>
                    <div class="small">
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-sun text-warning me-1"></i> Cuti Tahunan</span>
                            <span class="fw-bold">{{ $leaveSummary->total_annual }}x</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-heart-pulse text-danger me-1"></i> Cuti Sakit</span>
                            <span class="fw-bold">{{ $leaveSummary->total_sick }}x</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span><i class="bi bi-person text-primary me-1"></i> Cuti Pribadi</span>
                            <span class="fw-bold">{{ $leaveSummary->total_personal }}x</span>
                        </div>
                        <div class="d-flex justify-content-between pt-2 border-top">
                            <span><i class="bi bi-clock-history me-1"></i> Total Hari Cuti</span>
                            <span class="fw-bold">{{ $leaveSummary->total_days }} hari</span>
                        </div>
                    </div>

                    @if($pendingLeaves->count() > 0)
                        <hr>
                        <div class="small">
                            <span class="badge bg-warning bg-opacity-10 text-warning mb-2">
                                <i class="bi bi-hourglass-split me-1"></i>{{ $pendingLeaves->count() }} pengajuan pending
                            </span>
                            @foreach($pendingLeaves as $pl)
                                <div class="d-flex justify-content-between align-items-center mb-1 p-1 rounded bg-light">
                                    <span>{{ \Carbon\Carbon::parse($pl->start_date)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($pl->end_date)->translatedFormat('d M') }}</span>
                                    @php
                                        $typeLabels = ['annual' => 'Cuti', 'sick' => 'Sakit', 'personal' => 'Pribadi'];
                                    @endphp
                                    <span class="badge bg-warning">{{ $typeLabels[$pl->type] ?? $pl->type }}</span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold"><i class="bi bi-pie-chart text-info me-2"></i>Grafik Kehadiran</h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <div style="max-width:320px; width:100%;">
                        <canvas id="attendancePieChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Leaves Table -->
    @if($recentLeaves->count() > 0)
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-calendar-check text-warning me-2"></i>Riwayat Cuti Terbaru</h6>
            @if(Route::has($routePrefix . 'leaves.index'))
                <a href="{{ route($routePrefix . 'leaves.index', ['employee_id' => $employee->id]) }}" class="btn btn-sm btn-outline-warning">
                    <i class="bi bi-arrow-right me-1"></i> Semua Cuti
                </a>
            @endif
        </div>
        <div class="card-body p-2">
            <div class="table-responsive">
                <table class="table table-striped datatable table-stack mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jenis</th>
                            <th>Durasi</th>
                            <th>Alasan</th>
                            <th>Status</th>
                            <th>Disetujui Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentLeaves as $lv)
                            <tr>
                                <td data-label="Tanggal">{{ \Carbon\Carbon::parse($lv->start_date)->translatedFormat('d M') }} - {{ \Carbon\Carbon::parse($lv->end_date)->translatedFormat('d M Y') }}</td>
                                <td data-label="Jenis">
                                    @php
                                        $typeLabels = ['annual' => 'Cuti Tahunan', 'sick' => 'Cuti Sakit', 'personal' => 'Cuti Pribadi'];
                                        $typeIcons = ['annual' => 'bi-sun', 'sick' => 'bi-heart-pulse', 'personal' => 'bi-person'];
                                    @endphp
                                    <span><i class="{{ $typeIcons[$lv->type] ?? 'bi-calendar' }} me-1"></i>{{ $typeLabels[$lv->type] ?? $lv->type }}</span>
                                </td>
                                <td data-label="Durasi">{{ \Carbon\Carbon::parse($lv->start_date)->diffInDays(\Carbon\Carbon::parse($lv->end_date)) + 1 }} hari</td>
                                <td data-label="Alasan" class="text-truncate" style="max-width:180px;">{{ $lv->reason }}</td>
                                <td data-label="Status">
                                    @php
                                        $statusLabels = ['approved' => 'Disetujui', 'pending' => 'Pending', 'rejected' => 'Ditolak'];
                                        $statusColors = ['approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger'];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$lv->status] ?? 'secondary' }} bg-opacity-10 text-{{ $statusColors[$lv->status] ?? 'secondary' }}">
                                        {{ $statusLabels[$lv->status] ?? $lv->status }}
                                    </span>
                                </td>
                                <td data-label="Disetujui">{{ $lv->approver?->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Tabel Riwayat Absensi -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0 fw-bold"><i class="bi bi-list-check text-primary me-2"></i>Riwayat Absensi</h6>
            <span class="badge bg-primary bg-opacity-10 text-primary">{{ $attendances->total() }} data</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped datatable table-stack">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendances as $att)
                            <tr>
                                <td data-label="No">{{ $loop->iteration }}</td>
                                <td data-label="Tanggal">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('d F Y') }}</td>
                                <td data-label="Hari">{{ \Carbon\Carbon::parse($att->date)->translatedFormat('l') }}</td>
                                <td data-label="Check In">
                                    @if($att->check_in)
                                        <span class="badge bg-success bg-opacity-10 text-success">
                                            <i class="bi bi-box-arrow-in-right me-1"></i>{{ $att->check_in }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td data-label="Check Out">
                                    @if($att->check_out)
                                        <span class="badge bg-warning bg-opacity-10 text-warning">
                                            <i class="bi bi-box-arrow-right me-1"></i>{{ $att->check_out }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td data-label="Status">
                                    @php
                                        $statusLabels = ['present' => 'Hadir', 'permit' => 'Izin', 'sick' => 'Sakit', 'absent' => 'Alpha', 'late' => 'Terlambat'];
                                        $statusColors = ['present' => 'success', 'permit' => 'warning', 'sick' => 'danger', 'absent' => 'secondary', 'late' => 'warning'];
                                        $statusIcons = ['present' => 'bi-check-circle', 'permit' => 'bi-file-text', 'sick' => 'bi-heart-pulse', 'absent' => 'bi-x-circle', 'late' => 'bi-exclamation-triangle'];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$att->status] ?? 'secondary' }} bg-opacity-10 text-{{ $statusColors[$att->status] ?? 'secondary' }} fs-6">
                                        <i class="{{ $statusIcons[$att->status] ?? 'bi-question-circle' }} me-1"></i>
                                        {{ $statusLabels[$att->status] ?? $att->status }}
                                    </span>
                                </td>
                                <td data-label="Aksi">
                                    <div class="d-flex gap-1">
                                        @if(Route::has($routePrefix . 'attendances.edit'))
                                            <a href="{{ route($routePrefix . 'attendances.edit', $att) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                                        @endif
                                        @if(Route::has($routePrefix . 'attendances.destroy'))
                                            <form action="{{ route($routePrefix . 'attendances.destroy', $att) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Absensi', 'Absensi tanggal {{ \Carbon\Carbon::parse($att->date)->translatedFormat('d F Y') }} akan dihapus?', 'Ya, Hapus!', '#dc3545')">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">Belum ada data absensi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-3">
                {{ $attendances->links() }}
            </div>
        </div>
    </div>
@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    var ctx = document.getElementById('attendancePieChart');
    if (!ctx) return;

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: @json($chartLabels),
            datasets: [{
                data: @json($chartData),
                backgroundColor: ['#10b981', '#f59e0b', '#ef4444', '#6b7280', '#d97706'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 12,
                        usePointStyle: true,
                        font: { size: 12 }
                    }
                }
            }
        }
    });
});
</script>
@endsection
