@extends('layouts.app')
@section('title', 'Data Cuti')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Data Cuti</h4>
        @if(Route::has($routePrefix . 'leaves.create'))
            <a href="{{ route($routePrefix . 'leaves.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Ajukan Cuti</a>
        @endif
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="GET" action="{{ route($routePrefix . 'leaves.index') }}" class="row g-2 mb-3">
            <div class="col-md-4">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ request('status')=='pending'?'selected':'' }}>Pending</option>
                    <option value="approved" {{ request('status')=='approved'?'selected':'' }}>Disetujui</option>
                    <option value="rejected" {{ request('status')=='rejected'?'selected':'' }}>Ditolak</option>
                </select>
            </div>
            <div class="col-md-4"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Filter</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped datatable table-stack">
                <thead><tr><th>No</th><th>Karyawan</th><th>Jenis</th><th>Dari</th><th>Sampai</th><th>Alasan</th><th>Lampiran</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($leaves as $leave)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $leave->employee->full_name ?? '-' }}</td>
                            <td>{{ ucfirst($leave->type ?? '-') }}</td>
                            <td>{{ $leave->start_date }}</td>
                            <td>{{ $leave->end_date }}</td>
                            <td>{{ Str::limit($leave->reason, 30) }}</td>
                            <td>
                                @if($leave->attachment)
                                    <a href="{{ asset('storage/' . $leave->attachment) }}" target="_blank" class="text-primary" title="Lihat Lampiran">
                                        <i class="bi bi-paperclip fs-5"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td><span class="badge bg-{{ $leave->status == 'approved' ? 'success' : ($leave->status == 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($leave->status) }}</span></td>
                            <td>
                                @if(Route::has($routePrefix . 'leaves.show'))
                                    <a href="{{ route($routePrefix . 'leaves.show', $leave) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                @endif
                                @if($leave->status == 'pending' && Route::has($routePrefix . 'leaves.approve'))
                                    <form action="{{ route($routePrefix . 'leaves.approve', $leave) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Setujui Cuti', 'Cuti {{ $leave->employee->full_name ?? '-' }} akan disetujui?', 'Ya, Setujui!', '#10b981')">@csrf
                                        <button class="btn btn-sm btn-success"><i class="bi bi-check"></i></button>
                                    </form>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $leave->id }}"><i class="bi bi-x"></i></button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $leaves->links() }}
    </div></div>
    @if(Route::has($routePrefix . 'leaves.reject'))
    @foreach($leaves->where('status', 'pending') as $leave)
    <div class="modal fade" id="rejectModal{{ $leave->id }}" tabindex="-1">
        <div class="modal-dialog"><div class="modal-content">
            <form method="POST" action="{{ route($routePrefix . 'leaves.reject', $leave) }}">
                @csrf
                <div class="modal-header"><h5 class="modal-title">Tolak Cuti</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body"><textarea name="rejection_reason" class="form-control" placeholder="Alasan penolakan..." rows="3" required></textarea></div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger">Tolak</button></div>
            </form>
        </div></div>
    </div>
    @endforeach
    @endif
@endsection
@section('scripts')

@endsection
