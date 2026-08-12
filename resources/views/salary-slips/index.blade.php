@extends('layouts.app')
@section('title', 'Data Slip Gaji')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Data Slip Gaji</h4>
        @if(Auth::user()->role?->slug !== 'employee')
            <div class="d-flex gap-2">
                @if(Route::has($routePrefix . 'salary-slips.download-all'))
                <form method="GET" action="{{ route($routePrefix . 'salary-slips.download-all') }}" class="d-inline">
                    <button type="submit" class="btn btn-success" onclick="return confirmAction(this.form, 'Download Semua', 'Download semua slip gaji?', 'Ya, Download!', '#10b981')">
                        <i class="bi bi-download me-1"></i> Download Semua
                    </button>
                </form>
                @endif
                @if(Route::has($routePrefix . 'salary-slips.send-bulk'))
                <form method="POST" action="{{ route($routePrefix . 'salary-slips.send-bulk') }}" class="d-inline">
                    @csrf
                    <input type="hidden" name="month" value="{{ request('month') }}">
                    <input type="hidden" name="year" value="{{ request('year') }}">
                    <button type="submit" class="btn btn-primary" onclick="return confirmAction(this.form, 'Kirim Semua', 'Kirim slip gaji ke semua karyawan via email?', 'Ya, Kirim!', '#0d6efd')">
                        <i class="bi bi-envelope-paper me-1"></i> Kirim Semua
                    </button>
                </form>
                @endif
            </div>
        @endif
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="GET" action="{{ route($routePrefix . 'salary-slips.index') }}" class="row g-2 mb-3">
            <div class="col-md-8"><input type="text" name="search" class="form-control" placeholder="Cari..." value="{{ request('search') }}"></div>
            <div class="col-md-4"><button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Cari</button></div>
        </form>
        <div class="table-responsive">
            <table class="table table-striped datatable table-stack">
                <thead><tr><th>No</th><th>Karyawan</th><th>Periode</th><th>Gaji Bersih</th><th>Email</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($slips as $slip)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $slip->payroll->employee->full_name ?? '-' }}</td>
                            <td>{{ $slip->payroll ? sprintf('%02d', $slip->payroll->month).'/'.$slip->payroll->year : '-' }}</td>
                            <td>Rp {{ number_format($slip->payroll->net_salary ?? 0, 0, ',', '.') }}</td>
                            <td>
                                @if($slip->is_sent)
                                    <span class="badge bg-success bg-opacity-10 text-success" title="Terkirim {{ $slip->sent_at ? $slip->sent_at->format('d/m/Y H:i') : '-' }}">
                                        <i class="bi bi-envelope-check"></i>
                                    </span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route($routePrefix . 'salary-slips.show', $slip) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                <a href="{{ route($routePrefix . 'salary-slips.show', $slip) }}" target="_blank" class="btn btn-sm btn-primary"><i class="bi bi-printer"></i></a>
                                @if(Auth::user()->role?->slug !== 'employee')
                                    @if(Route::has($routePrefix . 'salary-slips.download'))
                                    <a href="{{ route($routePrefix . 'salary-slips.download', $slip) }}" class="btn btn-sm btn-success"><i class="bi bi-download"></i></a>
                                    @endif
                                    @if(Route::has($routePrefix . 'salary-slips.send-notification'))
                                        <form action="{{ route($routePrefix . 'salary-slips.send-notification', $slip) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Kirim Email', 'Kirim slip gaji {{ $slip->payroll ? sprintf('%02d', $slip->payroll->month).'/'.$slip->payroll->year : '-' }} ke {{ $slip->payroll->employee->full_name ?? '-' }}?', 'Ya, Kirim!', '#0d6efd')">@csrf
                                            <button class="btn btn-sm btn-primary"><i class="bi bi-envelope"></i></button>
                                        </form>
                                    @endif
                                @endif
                                @if(Auth::user()->role?->slug === 'employee')
                                    <a href="{{ route('employee.salary-slips.download', $slip) }}" class="btn btn-sm btn-success"><i class="bi bi-download"></i></a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $slips->links() }}
    </div></div>
@endsection
@section('scripts')

@endsection
