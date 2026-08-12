<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Penggajian</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; background: #f4f6f9; margin: 0; padding: 0; }
        .container { max-width: 600px; margin: 30px auto; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 4px 24px rgba(0,0,0,0.08); }
        .header { background: linear-gradient(135deg, #4f46e5, #6366f1); padding: 32px 30px; text-align: center; }
        .header h1 { margin: 0; font-size: 22px; font-weight: 700; color: #fff; }
        .header p { margin: 6px 0 0; font-size: 14px; color: rgba(255,255,255,0.85); }
        .body { padding: 30px; }
        .greeting { font-size: 16px; color: #1a1a2e; margin-bottom: 20px; }
        .greeting strong { color: #4f46e5; }
        .info-table { width: 100%; border-collapse: collapse; margin-bottom: 24px; }
        .info-table td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; font-size: 14px; }
        .info-table td:first-child { color: #6b7280; width: 140px; }
        .info-table td:last-child { font-weight: 600; color: #1a1a2e; }
        .salary-box { background: linear-gradient(135deg, #f0fdf4, #dcfce7); border-radius: 12px; padding: 20px; text-align: center; margin-bottom: 24px; }
        .salary-box .label { font-size: 13px; color: #166534; margin-bottom: 4px; }
        .salary-box .amount { font-size: 28px; font-weight: 800; color: #166534; }
        .btn { display: inline-block; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #fff; text-decoration: none; padding: 12px 24px; border-radius: 10px; font-weight: 600; font-size: 14px; }
        .footer { padding: 20px 30px; text-align: center; border-top: 1px solid #e5e7eb; font-size: 12px; color: #9ca3af; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>✅ Pembayaran Gaji</h1>
            <p>Periode {{ sprintf('%02d', $payroll->month) }}/{{ $payroll->year }}</p>
        </div>
        <div class="body">
            <div class="greeting">
                Halo <strong>{{ $payroll->employee->full_name ?? '-' }}</strong>,
            </div>
            <p style="color:#6b7280;font-size:14px;margin-bottom:20px;">
                Gaji Anda untuk periode <strong>{{ sprintf('%02d', $payroll->month) }}/{{ $payroll->year }}</strong> telah dibayarkan. Berikut detailnya:
            </p>

            <table class="info-table">
                <tr><td>Periode</td><td>{{ sprintf('%02d', $payroll->month) }}/{{ $payroll->year }}</td></tr>
                <tr><td>Departemen</td><td>{{ $payroll->department->name ?? '-' }}</td></tr>
                <tr><td>Jabatan</td><td>{{ $payroll->position->name ?? '-' }}</td></tr>
                <tr><td>Status</td><td><span style="color:#166534;font-weight:700;">LUNAS</span></td></tr>
                <tr><td>Tanggal Bayar</td><td>{{ $payroll->payment_date ?? now()->format('d/m/Y') }}</td></tr>
            </table>

            <div class="salary-box">
                <div class="label">Gaji Bersih (Take Home Pay)</div>
                <div class="amount">Rp {{ number_format($payroll->net_salary, 0, ',', '.') }}</div>
            </div>

            <div style="text-align:center;">
                <a href="{{ config('app.url') }}" class="btn">Lihat Detail Gaji</a>
            </div>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} {{ config('app.name') }}. Sistem Penggajian Karyawan Modern.
        </div>
    </div>
</body>
</html>
