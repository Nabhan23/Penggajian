@extends('layouts.app')
@section('title', 'Data Absensi')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h4 class="fw-bold mb-0">Data Absensi</h4>
        <div class="d-flex gap-2">
            @php $createRoute = $routePrefix . 'attendances.create'; @endphp
            @if(Route::has($createRoute))
                <a href="{{ route($createRoute) }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah</a>
            @endif
            @if(in_array(Auth::user()->role?->slug, ['admin', 'hrd']))
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#absenModal">
                    <i class="bi bi-hand-index-thumb me-1"></i> Absen
                </button>
            @endif
        </div>
    </div>

    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="GET" action="{{ route($routePrefix . 'attendances.index') }}" class="row g-2 mb-3">
            <div class="col-md-4"><input type="date" name="date" class="form-control" value="{{ request('date') }}"></div>
            <div class="col-md-4"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Filter</button></div>
            @if(request()->anyFilled(['date', 'employee_id']))
                <div class="col-md-4"><a href="{{ route($routePrefix . 'attendances.index') }}" class="btn btn-outline-secondary w-100"><i class="bi bi-x-circle me-1"></i> Reset</a></div>
            @endif
        </form>
        <div class="table-responsive">
            <table class="table table-striped datatable table-stack">
                <thead><tr><th>No</th><th>Karyawan</th><th>Tanggal</th><th>Check In</th><th>Check Out</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($attendances as $att)
                        <tr>
                            <td data-label="No">{{ $loop->iteration }}</td>
                            <td data-label="Karyawan">
                                @if($att->employee && Route::has($routePrefix . 'employees.show'))
                                    <a href="{{ route($routePrefix . 'employees.show', $att->employee) }}" class="btn btn-sm btn-success d-inline-flex align-items-center gap-1">
                                        <i class="bi bi-person-circle"></i>
                                        {{ $att->employee->full_name }}
                                    </a>
                                @else
                                    {{ $att->employee->full_name ?? '-' }}
                                @endif
                            </td>
                            <td data-label="Tanggal">{{ $att->date }}</td>
                            <td data-label="Check In">
                                @if($att->check_in)
                                    <span class="badge bg-success bg-opacity-10 text-success"><i class="bi bi-box-arrow-in-right me-1"></i>{{ $att->check_in }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td data-label="Check Out">
                                @if($att->check_out)
                                    <span class="badge bg-warning bg-opacity-10 text-warning"><i class="bi bi-box-arrow-right me-1"></i>{{ $att->check_out }}</span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td data-label="Status">
                                @php
                                    $statusLabels = ['present' => 'Hadir', 'permit' => 'Izin', 'sick' => 'Sakit', 'absent' => 'Alpha', 'late' => 'Terlambat'];
                                    $statusColors = ['present' => 'success', 'permit' => 'warning', 'sick' => 'danger', 'absent' => 'secondary', 'late' => 'warning'];
                                @endphp
                                <span class="badge bg-{{ $statusColors[$att->status] ?? 'secondary' }} bg-opacity-10 text-{{ $statusColors[$att->status] ?? 'secondary' }}">
                                    {{ $statusLabels[$att->status] ?? $att->status }}
                                </span>
                            </td>
                            <td data-label="Aksi">
                                <div class="d-flex gap-1">
                                    @if(Route::has($routePrefix . 'attendances.edit'))
                                        <a href="{{ route($routePrefix . 'attendances.edit', $att) }}" class="btn btn-sm btn-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                                    @endif
                                    @if(Route::has($routePrefix . 'attendances.destroy'))
                                        <form action="{{ route($routePrefix . 'attendances.destroy', $att) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Hapus Absensi', 'Absensi {{ $att->employee->full_name ?? '-' }} tanggal {{ $att->date }} akan dihapus?', 'Ya, Hapus!', '#dc3545')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-3">
            {{ $attendances->links() }}
        </div>
    </div></div>

    @php $quickAttendanceRoute = $routePrefix . 'attendances.quick-attendance'; @endphp
    @if(in_array(Auth::user()->role?->slug, ['admin', 'hrd']) && Route::has($quickAttendanceRoute))
    <!-- Modal Absen Cepat -->
    <div class="modal fade" id="absenModal" tabindex="-1" aria-labelledby="absenModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title fw-bold" id="absenModalLabel">
                        <i class="bi bi-hand-index-thumb text-success me-2"></i>Absen Karyawan
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST" action="{{ route($quickAttendanceRoute) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Pilih Karyawan <span class="text-danger">*</span></label>
                            <select name="employee_id" class="form-select" required>
                                <option value="">-- Pilih Karyawan --</option>
                                @foreach($employees as $e)
                                    <option value="{{ $e->id }}">{{ $e->full_name }} ({{ $e->position?->name ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal</label>
                            <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}">
                        </div>
                        <div class="alert alert-info d-flex align-items-center gap-2 mb-0">
                            <i class="bi bi-info-circle-fill flex-shrink-0"></i>
                            <small>Pilih karyawan lalu klik tombol aksi di bawah untuk mencatat kehadiran.</small>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 d-flex gap-2">
                        <button type="submit" name="action" value="checkin" class="btn btn-success flex-fill">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Check In
                        </button>
                        <button type="submit" name="action" value="checkout" class="btn btn-warning flex-fill text-white">
                            <i class="bi bi-box-arrow-right me-1"></i> Check Out
                        </button>
                        <button type="button" class="btn btn-secondary flex-fill" data-bs-dismiss="modal">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
@endsection
@section('scripts')

@endsection
