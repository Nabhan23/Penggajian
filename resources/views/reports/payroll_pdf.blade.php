<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Penggajian</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #f59e0b; padding-bottom: 12px; }
        .header h1 { font-size: 16px; color: #1a1a2e; margin-bottom: 4px; }
        .header p { font-size: 9px; color: #666; }
        .summary { margin-bottom: 15px; padding: 10px; background: #fffbeb; border-radius: 6px; border: 1px solid #fde68a; }
        .summary table { width: 100%; }
        .summary td { font-size: 9px; padding: 2px 8px; }
        .summary .label { color: #666; width: 140px; }
        .summary .value { font-weight: bold; color: #92400e; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data th { background: #f59e0b; color: #fff; padding: 7px 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        table.data td { padding: 5px 6px; border-bottom: 1px solid #e5e7eb; font-size: 9px; }
        table.data tr:nth-child(even) { background: #fffbeb; }
        table.data .text-right { text-align: right; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 8px; font-weight: bold; }
        .badge-paid { background: #dcfce7; color: #166534; }
        .badge-draft { background: #fef9c3; color: #854d0e; }
        .total-row td { font-weight: bold; background: #fef3c7 !important; border-top: 2px solid #f59e0b; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 8px; color: #999; padding: 8px 20px; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN PENGGAJIAN</h1>
        <p>PayrollPro - Sistem Penggajian Karyawan Modern</p>
        <p>Generate: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="summary">
        <table>
            <tr>
                <td class="label">Total Payroll</td>
                <td class="value">{{ $payrolls->count() }} record</td>
                <td class="label">Total Gaji Pokok</td>
                <td class="value">Rp {{ number_format($payrolls->sum('base_salary'), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Total Tunjangan</td>
                <td class="value">Rp {{ number_format($payrolls->sum('allowance_total'), 0, ',', '.') }}</td>
                <td class="label">Total Potongan</td>
                <td class="value">Rp {{ number_format($payrolls->sum('deduction_total'), 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Dibayar</td>
                <td class="value">{{ $payrolls->where('status', 'paid')->count() }}</td>
                <td class="label">Total Gaji Bersih</td>
                <td class="value">Rp {{ number_format($payrolls->sum('net_salary'), 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Departemen</th>
                <th>Periode</th>
                <th class="text-right">Gaji Pokok</th>
                <th class="text-right">Tunjangan</th>
                <th class="text-right">Potongan</th>
                <th class="text-right">Gaji Bersih</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @php $totalNet = 0; @endphp
            @forelse($payrolls as $p)
                @php $totalNet += $p->net_salary; @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->employee->nik ?? '-' }}</td>
                    <td>{{ $p->employee->full_name ?? '-' }}</td>
                    <td>{{ $p->department->name ?? '-' }}</td>
                    <td>{{ sprintf('%02d', $p->month) }}/{{ $p->year }}</td>
                    <td class="text-right">Rp {{ number_format($p->base_salary, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($p->allowance_total, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($p->deduction_total, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($p->net_salary, 0, ',', '.') }}</td>
                    <td><span class="badge badge-{{ $p->status }}">{{ $p->status == 'paid' ? 'Dibayar' : 'Draft' }}</span></td>
                </tr>
            @empty
                <tr><td colspan="10" style="text-align:center;color:#999;">Tidak ada data penggajian.</td></tr>
            @endforelse
            @if($payrolls->count() > 0)
                <tr class="total-row">
                    <td colspan="5" style="text-align:right;">TOTAL</td>
                    <td class="text-right">Rp {{ number_format($payrolls->sum('base_salary'), 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($payrolls->sum('allowance_total'), 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($payrolls->sum('deduction_total'), 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($totalNet, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Laporan ini digenerate otomatis oleh PayrollPro pada {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
