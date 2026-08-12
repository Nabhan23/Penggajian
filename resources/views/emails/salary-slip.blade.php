<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Slip Gaji Terbaru</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 30px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #06b6d4, #0891b2); padding: 32px 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 700; color: #fff; }
        .header p { margin: 6px 0 0; font-size: 14px; color: rgba(255,255,255,0.85); }
        .body { padding: 30px; }
        .greeting { font-size: 16px; color: #1a1a2e; margin-bottom: 20px; }
        .greeting strong { color: #0891b2; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .info-table td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        .info-table td:first-child { color: #6b7280; width: 140px; }
        .info-table td:last-child { font-weight: 600; color: #1a1a2e; }
        .summary-box { background: #f0f9ff; border-radius: 12px; padding: 20px; margin-bottom: 24px; }
        .summary-row { display: flex; justify-content: space-between; padding: 6px 0; font-size: 14px; }
        .summary-row.total { border-top: 2px solid #0891b2; margin-top: 8px; padding-top: 10px; font-weight: 800; color: #0891b2; font-size: 16px; }
        .note { font-size: 13px; color: #6b7280; background: #f9fafb; border-radius: 8px; padding: 12px; margin-bottom: 20px; }
        .btn { display: inline-block; background: linear-gradient(135deg, #06b6d4, #0891b2); color: #fff; text-decoration: none; padding: 12px 28px; border-radius: 10px; font-weight: 600; font-size: 14px; }
        .btn-download { background: linear-gradient(135deg, #4f46e5, #6366f1); margin-left: 8px; }
        .footer { padding: 20px 30px; text-align: center; border-top: 1px solid #e5e7eb; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    @php $slip = $salarySlip; $pay = $slip->payroll; @endphp
    <div class="container">
        <div class="header">
            <h1>📄 Slip Gaji Tersedia</h1>
            <p>No. {{ $slip->slip_number ?? '-' }}</p>
        </div>
        <div class="body">
            <div class="greeting">
                Halo <strong>{{ $pay->employee->full_name ?? '-' }}</strong>,
            </div>
            <p style="color:#6b7280;font-size:14px;margin-bottom:20px;">
                Slip gaji Anda untuk periode <strong>{{ sprintf('%02d', $pay->month) }}/{{ $pay->year }}</strong> telah tersedia. Silakan unduh PDF terlampir atau lihat ringkasan di bawah ini:
            </p>

            <table class="info-table">
                <tr><td>Periode</td><td>{{ sprintf('%02d', $pay->month) }}/{{ $pay->year }}</td></tr>
                <tr><td>Departemen</td><td>{{ $pay->department->name ?? '-' }}</td></tr>
                <tr><td>Jabatan</td><td>{{ $pay->position->name ?? '-' }}</td></tr>
                <tr><td>Status</td><td><span style="color:#166534;font-weight:700;">{{ $pay->status == 'paid' ? 'LUNAS' : 'DRAFT' }}</span></td></tr>
            </table>

            <div class="summary-box">
                <div class="summary-row"><span>Gaji Pokok</span><span>Rp {{ number_format($pay->base_salary, 0, ',', '.') }}</span></div>
                <div class="summary-row"><span>Tunjangan</span><span>+ Rp {{ number_format($pay->allowance_total, 0, ',', '.') }}</span></div>
                <div class="summary-row"><span>Bonus</span><span>+ Rp {{ number_format($pay->bonus_total ?? 0, 0, ',', '.') }}</span></div>
                <div class="summary-row"><span>Potongan</span><span>- Rp {{ number_format($pay->deduction_total, 0, ',', '.') }}</span></div>
                <div class="summary-row"><span>Pajak (PPH)</span><span>- Rp {{ number_format($pay->tax ?? 0, 0, ',', '.') }}</span></div>
                <div class="summary-row"><span>BPJS</span><span>- Rp {{ number_format($pay->bpjs ?? 0, 0, ',', '.') }}</span></div>
                <div class="summary-row total"><span>Gaji Bersih</span><span>Rp {{ number_format($pay->net_salary, 0, ',', '.') }}</span></div>
            </div>

            <div style="text-align:center;">
                <a href="{{ config('app.url') . '/employee/salary-slips/' . $slip->id }}" class="btn">Lihat Detail</a>
            </div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Slip gaji ini adalah dokumen resmi perusahaan.
        </div>
    </div>
</body>
</html>
