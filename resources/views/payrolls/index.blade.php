@extends('layouts.app')
@section('title', 'Data Penggajian')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Data Penggajian</h4>
        @if(Route::has($routePrefix . 'payrolls.create'))
        <div class="d-flex gap-2">
            <a href="{{ route($routePrefix . 'payrolls.create') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah</a>
        </div>
        @endif
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <div class="row g-2 mb-3">
            <form method="GET" action="{{ route($routePrefix . 'payrolls.index') }}" class="row g-2">
                <div class="col-md-3">
                    <select name="month" class="form-select">
                        <option value="">Semua Bulan</option>
                        @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ request('month')==$m?'selected':'' }}>{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="year" class="form-select">
                        <option value="">Semua Tahun</option>
                        @for($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ request('year')==$y?'selected':'' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="draft" {{ request('status')=='draft'?'selected':'' }}>Draft</option>
                        <option value="paid" {{ request('status')=='paid'?'selected':'' }}>Dibayar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100"><i class="bi bi-search me-1"></i> Filter</button>
                </div>
            </form>
            @if(Route::has($routePrefix . 'payrolls.generate'))
            <div class="col-md-2">
                <form method="POST" action="{{ route($routePrefix . 'payrolls.generate') }}" onsubmit="return confirmAction(this, 'Generate Payroll', 'Data lama untuk periode {{ request('month', date('n')) }}/{{ request('year', date('Y')) }} akan dihapus dan digenerate ulang. Lanjutkan?', 'Ya, Generate!', '#10b981')">
                    @csrf
                    <input type="hidden" name="month" value="{{ request('month', date('n')) }}">
                    <input type="hidden" name="year" value="{{ request('year', date('Y')) }}">
                    <button type="submit" class="btn btn-success w-100"><i class="bi bi-gear me-1"></i> Generate</button>
                </form>
            </div>
            @endif
        </div>
        <div class="table-responsive">
            <table class="table table-striped datatable table-stack">
                <thead><tr><th>No</th><th>Karyawan</th><th>Departemen</th><th>Periode</th><th>Gaji Bersih</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($payrolls as $p)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $p->employee->full_name ?? '-' }}</td>
                            <td>{{ $p->department->name ?? '-' }}</td>
                            <td>{{ sprintf('%02d', $p->month) }}/{{ $p->year }}</td>
                            <td>Rp {{ number_format($p->net_salary, 0, ',', '.') }}</td>
                            <td><span class="badge bg-{{ $p->status == 'paid' ? 'success' : 'warning' }}">{{ ucfirst($p->status) }}</span></td>
                            <td>
                                <a href="{{ route($routePrefix . 'payrolls.show', $p) }}" class="btn btn-sm btn-info"><i class="bi bi-eye"></i></a>
                                @if($p->status == 'draft' && Route::has($routePrefix . 'payrolls.mark-paid'))
                                    <form action="{{ route($routePrefix . 'payrolls.mark-paid', $p) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Tandai Dibayar', 'Payroll {{ $p->employee->full_name ?? '-' }} periode {{ sprintf('%02d', $p->month) }}/{{ $p->year }} akan ditandai LUNAS?', 'Ya, Bayar!', '#10b981')">@csrf
                                        <button class="btn btn-sm btn-success"><i class="bi bi-check-circle"></i></button>
                                    </form>
                                @endif
                                @if($p->status == 'paid' && Route::has($routePrefix . 'payrolls.send-notification'))
                                    <form action="{{ route($routePrefix . 'payrolls.send-notification', $p) }}" method="POST" class="d-inline" onsubmit="return confirmAction(this, 'Kirim Email', 'Kirim notifikasi gaji ke {{ $p->employee->full_name ?? '-' }}?', 'Ya, Kirim!', '#0d6efd')">@csrf
                                        <button class="btn btn-sm btn-primary" title="Kirim Email">
                                            <i class="bi bi-envelope{{ $p->is_notified ? '-check text-warning' : '' }}"></i>
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $payrolls->links() }}
    </div></div>
@endsection
@section('scripts')

@endsection
