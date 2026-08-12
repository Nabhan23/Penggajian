<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Karyawan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 12px; }
        .header h1 { font-size: 16px; color: #1a1a2e; margin-bottom: 4px; }
        .header p { font-size: 9px; color: #666; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table th { background: #4f46e5; color: #fff; padding: 7px 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        table td { padding: 5px 6px; border-bottom: 1px solid #e5e7eb; font-size: 9px; }
        table tr:nth-child(even) { background: #f8fafc; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 8px; font-weight: bold; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 8px; color: #999; padding: 8px 20px; border-top: 1px solid #e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>DATA KARYAWAN</h1>
        <p>PayrollPro - Sistem Penggajian Karyawan Modern</p>
        <p>Tanggal: {{ now()->format('d F Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Departemen</th>
                <th>Jabatan</th>
                <th>Tgl Masuk</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $emp)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $emp->nik }}</td>
                    <td>{{ $emp->full_name }}</td>
                    <td>{{ $emp->department->name ?? '-' }}</td>
                    <td>{{ $emp->position->name ?? '-' }}</td>
                    <td>{{ $emp->hire_date ? date('d/m/Y', strtotime($emp->hire_date)) : '-' }}</td>
                    <td><span class="badge" style="background:{{ $emp->status == 'active' ? '#dcfce7' : '#f3f4f6' }};color:{{ $emp->status == 'active' ? '#166534' : '#6b7280' }};">{{ $emp->status }}</span></td>
                </tr>
            @empty
                <tr><td colspan="7" style="text-align:center;color:#999;">Tidak ada data karyawan.</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="footer">Laporan digenerate otomatis oleh PayrollPro pada {{ now()->format('d/m/Y H:i') }}</div>
</body>
</html>
