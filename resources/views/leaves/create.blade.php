@extends('layouts.app')
@section('title', 'Ajukan Cuti')
@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="fw-bold">Ajukan Cuti</h4>
        <a href="{{ route($routePrefix . 'leaves.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
    </div>
    <div class="card border-0 shadow-sm"><div class="card-body">
        <form method="POST" action="{{ route($routePrefix . 'leaves.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                @if($routePrefix !== 'employee.')
                <div class="col-12 col-md-6">
                    <label class="form-label">Karyawan</label>
                    <select name="employee_id" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        @foreach($employees as $e)
                            <option value="{{ $e->id }}">{{ $e->full_name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-12 col-md-6">
                    <label class="form-label">Jenis Cuti</label>
                    <select name="type" class="form-select" required id="leaveTypeSelect">
                        <option value="annual">Cuti Tahunan</option>
                        <option value="sick">Cuti Sakit</option>
                        <option value="personal">Cuti Pribadi</option>
                    </select>
                </div>
                @if(isset($annualLeaveRemaining))
                <div class="col-12 col-md-6">
                    <div class="annual-balance-card" id="annualBalanceCard">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-calendar-check fs-5"></i>
                            <div>
                                <div class="small text-muted">Sisa Cuti Tahunan {{ now()->year }}</div>
                                <div class="fw-bold" style="font-size:1.1rem;">{{ $annualLeaveRemaining }} / 12 hari</div>
                            </div>
                        </div>
                        @if($annualLeaveRemaining == 0)
                            <div class="small text-danger mt-1">
                                <i class="bi bi-exclamation-circle me-1"></i>Kuota cuti tahunan Anda sudah habis.
                            </div>
                        @endif
                    </div>
                </div>
                @endif
                <div class="col-12 col-md-6">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Alasan</label>
                    <textarea name="reason" class="form-control" rows="3" required></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Lampiran <small class="text-muted">(opsional, max 2MB)</small></label>
                    <div class="file-upload-wrapper">
                        <input type="file" name="attachment" class="form-control @error('attachment') is-invalid @enderror" id="attachmentInput" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx">
                        @error('attachment')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div id="filePreview" class="mt-2 d-none">
                            <div class="d-flex align-items-center gap-2 p-2 rounded" style="background:#f0fdf4;border:1px solid #bbf7d0;">
                                <i class="bi bi-paperclip text-success"></i>
                                <span id="fileName" class="small fw-medium text-success"></span>
                                <button type="button" class="btn btn-sm btn-outline-danger ms-auto" onclick="clearFile()">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Simpan</button>
                <a href="{{ route($routePrefix . 'leaves.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div></div>
@endsection
@section('scripts')
<script>
// File preview
const attInput = document.getElementById('attachmentInput');
if (attInput) {
    attInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        const preview = document.getElementById('filePreview');
        const fileName = document.getElementById('fileName');
        if (file) {
            fileName.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            preview.classList.remove('d-none');
        } else {
            preview.classList.add('d-none');
        }
    });
}
function clearFile() {
    const input = document.getElementById('attachmentInput');
    if (input) { input.value = ''; }
    document.getElementById('filePreview')?.classList.add('d-none');
}

// Annual leave balance visibility
const typeSelect = document.getElementById('leaveTypeSelect');
const balanceCard = document.getElementById('annualBalanceCard');
if (typeSelect && balanceCard) {
    function toggleBalance() {
        balanceCard.closest('.col-md-6').style.display = typeSelect.value === 'annual' ? 'block' : 'none';
    }
    toggleBalance();
    typeSelect.addEventListener('change', toggleBalance);
}
</script>
<style>
.annual-balance-card {
    background: linear-gradient(135deg, #eff6ff, #f0fdf4);
    border: 1px solid #bbf7d0;
    border-radius: 10px;
    padding: 12px 16px;
    transition: all 0.2s ease;
}
.annual-balance-card:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 8px rgba(0,0,0,0.06);
}
</style>
@endsection
