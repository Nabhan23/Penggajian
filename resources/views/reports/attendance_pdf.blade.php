<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #06b6d4; padding-bottom: 12px; }
        .header h1 { font-size: 16px; color: #1a1a2e; margin-bottom: 4px; }
        .header p { font-size: 9px; color: #666; }
        .summary { margin-bottom: 15px; padding: 10px; background: #f0fdff; border-radius: 6px; border: 1px solid #cffafe; }
        .summary table { width: 100%; }
        .summary td { font-size: 9px; padding: 2px 8px; }
        .summary .label { color: #666; width: 140px; }
        .summary .value { font-weight: bold; color: #0e7490; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data th { background: #06b6d4; color: #fff; padding: 7px 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        table.data td { padding: 5px 6px; border-bottom: 1px solid #e5e7eb; font-size: 9px; }
        table.data tr:nth-child(even) { background: #f0fdff; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 8px; font-weight: bold; }
        .badge-present { background: #dcfce7; color: #166534; }
        .badge-permit { background: #fef9c3; color: #854d0e; }
        .badge-sick { background: #ffe4e6; color: #9f1239; }
        .badge-absent { background: #fee2e2; color: #991b1b; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 8px; color: #999; padding: 8px 20px; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ABSENSI KARYAWAN</h1>
        <p>PayrollPro - Sistem Penggajian Karyawan Modern</p>
        <p>Generate: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <div class="summary">
        <table>
            <tr>
                <td class="label">Total Data Absensi</td>
                <td class="value">{{ $attendances->count() }} record</td>
                <td class="label">Hadir</td>
                <td class="value">{{ $attendances->where('status', 'present')->count() }}</td>
                <td class="label">Izin</td>
                <td class="value">{{ $attendances->where('status', 'permit')->count() }}</td>
            </tr>
            <tr>
                <td class="label">Sakit</td>
                <td class="value">{{ $attendances->where('status', 'sick')->count() }}</td>
                <td class="label">Alpha</td>
                <td class="value">{{ $attendances->where('status', 'absent')->count() }}</td>
                <td></td>
                <td></td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama Karyawan</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Status</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $att)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $att->employee->nik ?? '-' }}</td>
                    <td>{{ $att->employee->full_name ?? '-' }}</td>
                    <td>{{ $att->date ? date('d/m/Y', strtotime($att->date)) : '-' }}</td>
                    <td>{{ $att->check_in ?? '-' }}</td>
                    <td>{{ $att->check_out ?? '-' }}</td>
                    <td>
                        @php
                            $statusMap = ['present' => 'Hadir', 'permit' => 'Izin', 'sick' => 'Sakit', 'absent' => 'Alpha'];
                        @endphp
                        <span class="badge badge-{{ $att->status }}">{{ $statusMap[$att->status] ?? ucfirst($att->status) }}</span>
                    </td>
                    <td>{{ $att->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;color:#999;">Tidak ada data absensi.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan ini digenerate otomatis oleh PayrollPro pada {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
