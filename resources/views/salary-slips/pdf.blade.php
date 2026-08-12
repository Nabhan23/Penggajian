<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Slip Gaji - {{ $salarySlip->payroll->employee->full_name ?? '-' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; padding: 0; }
        .page { padding: 25px; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #4f46e5; padding-bottom: 12px; }
        .header h1 { font-size: 18px; color: #1a1a2e; margin-bottom: 2px; letter-spacing: 1px; }
        .header .sub { font-size: 9px; color: #666; }
        .header .slip-number { font-size: 9px; color: #4f46e5; margin-top: 4px; font-weight: bold; }
        .employee-info { margin-bottom: 15px; padding: 12px; background: #f8fafc; border-radius: 6px; border: 1px solid #e5e7eb; }
        .employee-info table { width: 100%; }
        .employee-info td { font-size: 9px; padding: 3px 6px; }
        .employee-info .label { color: #666; width: 120px; }
        .employee-info .value { font-weight: 600; color: #1a1a2e; }
        .payroll-period { text-align: center; margin-bottom: 12px; padding: 6px; background: #eef2ff; border-radius: 4px; font-size: 11px; font-weight: bold; color: #4f46e5; }
        table.details { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table.details th { background: #4f46e5; color: #fff; padding: 6px 10px; text-align: left; font-size: 9px; text-transform: uppercase; letter-spacing: 0.5px; }
        table.details th.text-right { text-align: right; }
        table.details td { padding: 5px 10px; border-bottom: 1px solid #e5e7eb; font-size: 9px; }
        table.details td.text-right { text-align: right; }
        table.details tr:nth-child(even) { background: #f8fafc; }
        table.details .subtotal td { font-weight: 600; background: #eef2ff; border-top: 1px solid #c7d2fe; }
        table.details .grand-total td { font-weight: bold; background: #4f46e5 !important; color: #fff; border: none; font-size: 11px; }
        table.details .grand-total td.text-right { font-size: 13px; }
        .deduction-section { margin-top: 15px; }
        .earnings-section { margin-bottom: 0; }
        .separator { margin: 10px 0; border: none; border-top: 2px dashed #e5e7eb; }
        .footer { text-align: center; margin-top: 25px; padding-top: 12px; border-top: 1px solid #e5e7eb; font-size: 8px; color: #999; }
        .signature { margin-top: 25px; }
        .signature table { width: 100%; }
        .signature td { width: 33%; text-align: center; padding-top: 35px; font-size: 9px; }
        .signature .line { border-top: 1px solid #333; width: 150px; margin: 0 auto 5px; }
        .status-badge { display: inline-block; padding: 3px 12px; border-radius: 12px; background: #dcfce7; color: #166534; font-size: 9px; font-weight: bold; }
    </style>
</head>
<body>
    <div class="page">
        <div class="header">
            <h1>SLIP GAJI</h1>
            <div class="sub">PayrollPro - Sistem Penggajian Karyawan Modern</div>
            <div class="slip-number">No. Slip: {{ $salarySlip->slip_number ?? '-' }}</div>
        </div>

        <div class="employee-info">
            <table>
                <tr>
                    <td class="label">Nama Karyawan</td>
                    <td class="value">{{ $salarySlip->payroll->employee->full_name ?? '-' }}</td>
                    <td class="label">NIK</td>
                    <td class="value">{{ $salarySlip->payroll->employee->nik ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Departemen</td>
                    <td class="value">{{ $salarySlip->payroll->department->name ?? '-' }}</td>
                    <td class="label">Jabatan</td>
                    <td class="value">{{ $salarySlip->payroll->position->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label">Status</td>
                    <td class="value"><span class="status-badge">LUNAS</span></td>
                    <td class="label">Tanggal Bayar</td>
                    <td class="value">{{ $salarySlip->payroll->payment_date ? date('d/m/Y', strtotime($salarySlip->payroll->payment_date)) : '-' }}</td>
                </tr>
            </table>
        </div>

        <div class="payroll-period">
            PERIODE: {{ strtoupper(\Carbon\Carbon::create()->month($salarySlip->payroll->month)->translatedFormat('F')) }} {{ $salarySlip->payroll->year }}
        </div>

        <table class="details earnings-section">
            <thead>
                <tr>
                    <th style="width:60%;">Pendapatan</th>
                    <th class="text-right" style="width:40%;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Gaji Pokok</td>
                    <td class="text-right">{{ number_format($salarySlip->payroll->base_salary, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Total Tunjangan</td>
                    <td class="text-right">{{ number_format($salarySlip->payroll->allowance_total, 0, ',', '.') }}</td>
                </tr>
                @if($salarySlip->payroll->bonus_total > 0)
                <tr>
                    <td>Bonus</td>
                    <td class="text-right">{{ number_format($salarySlip->payroll->bonus_total, 0, ',', '.') }}</td>
                </tr>
                @endif
                @foreach($salarySlip->payroll->details->where('type', 'allowance') as $detail)
                <tr style="font-size:8px;color:#666;">
                    <td>&nbsp;&nbsp;&nbsp;— {{ $detail->name }}</td>
                    <td class="text-right">{{ number_format($detail->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                <tr class="subtotal">
                    <td>Total Pendapatan</td>
                    <td class="text-right">{{ number_format($salarySlip->payroll->base_salary + $salarySlip->payroll->allowance_total + $salarySlip->payroll->bonus_total, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <hr class="separator">

        <table class="details">
            <thead>
                <tr>
                    <th style="width:60%;">Potongan</th>
                    <th class="text-right" style="width:40%;">Jumlah (Rp)</th>
                </tr>
            </thead>
            <tbody>
                @if($salarySlip->payroll->deduction_total > 0)
                <tr>
                    <td>Total Potongan</td>
                    <td class="text-right">{{ number_format($salarySlip->payroll->deduction_total, 0, ',', '.') }}</td>
                </tr>
                @endif
                @foreach($salarySlip->payroll->details->where('type', 'deduction') as $detail)
                <tr style="font-size:8px;color:#666;">
                    <td>&nbsp;&nbsp;&nbsp;— {{ $detail->name }}</td>
                    <td class="text-right">{{ number_format($detail->amount, 0, ',', '.') }}</td>
                </tr>
                @endforeach
                @if($salarySlip->payroll->tax > 0)
                <tr>
                    <td>Pajak (PPh 21)</td>
                    <td class="text-right">{{ number_format($salarySlip->payroll->tax, 0, ',', '.') }}</td>
                </tr>
                @endif
                @if($salarySlip->payroll->bpjs > 0)
                <tr>
                    <td>BPJS Kesehatan & Ketenagakerjaan</td>
                    <td class="text-right">{{ number_format($salarySlip->payroll->bpjs, 0, ',', '.') }}</td>
                </tr>
                @endif
                @if($salarySlip->payroll->deduction_total == 0 && $salarySlip->payroll->tax == 0 && $salarySlip->payroll->bpjs == 0)
                <tr>
                    <td colspan="2" style="text-align:center;color:#999;">Tidak ada potongan</td>
                </tr>
                @endif
                <tr class="subtotal">
                    <td>Total Potongan</td>
                    <td class="text-right">{{ number_format($salarySlip->payroll->deduction_total + $salarySlip->payroll->tax + $salarySlip->payroll->bpjs, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <table class="details" style="margin-top:12px;">
            <tbody>
                <tr class="grand-total">
                    <td style="width:60%;">GAJI BERSIH (Take Home Pay)</td>
                    <td class="text-right" style="width:40%;">Rp {{ number_format($salarySlip->payroll->net_salary, 0, ',', '.') }}</td>
                </tr>
            </tbody>
        </table>

        <div class="signature">
            <table>
                <tr>
                    <td>
                        <div class="line"></div>
                        <div>Karyawan</div>
                    </td>
                    <td>
                        <div class="line"></div>
                        <div>Mengetahui</div>
                    </td>
                    <td>
                        <div class="line"></div>
                        <div>Hormat Kami,</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="footer">
            Slip gaji ini digenerate otomatis oleh PayrollPro — {{ now()->format('d/m/Y H:i') }}
        </div>
    </div>
</body>
</html>
