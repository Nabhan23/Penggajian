<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Karyawan</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 10px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #4f46e5; padding-bottom: 12px; }
        .header h1 { font-size: 16px; color: #1a1a2e; margin-bottom: 4px; }
        .header p { font-size: 9px; color: #666; }
        .summary { margin-bottom: 15px; padding: 10px; background: #f8fafc; border-radius: 6px; }
        .summary table { width: 100%; }
        .summary td { font-size: 9px; padding: 2px 8px; }
        .summary .label { color: #666; width: 120px; }
        .summary .value { font-weight: bold; color: #1a1a2e; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        table.data th { background: #4f46e5; color: #fff; padding: 7px 6px; text-align: left; font-size: 9px; text-transform: uppercase; }
        table.data td { padding: 5px 6px; border-bottom: 1px solid #e5e7eb; font-size: 9px; }
        table.data tr:nth-child(even) { background: #f8fafc; }
        table.data tr:hover { background: #eef2ff; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 8px; font-weight: bold; }
        .badge-active { background: #dcfce7; color: #166534; }
        .badge-inactive { background: #f3f4f6; color: #6b7280; }
        .badge-resigned { background: #fee2e2; color: #991b1b; }
        .footer { position: fixed; bottom: 0; left: 0; right: 0; text-align: center; font-size: 8px; color: #999; padding: 8px 20px; border-top: 1px solid #e5e7eb; }
        .page-break { page-break-after: always; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA KARYAWAN</h1>
        <p>PayrollPro - Sistem Penggajian Karyawan Modern</p>
        <p>Periode: {{ now()->format('d F Y') }}</p>
    </div>

    <div class="summary">
        <table>
            <tr>
                <td class="label">Total Karyawan</td>
                <td class="value">{{ $employees->count() }} orang</td>
                <td class="label">Karyawan Aktif</td>
                <td class="value">{{ $employees->where('status', 'active')->count() }} orang</td>
            </tr>
        </table>
    </div>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>NIK</th>
                <th>Nama</th>
                <th>Jenis Kelamin</th>
                <th>Departemen</th>
                <th>Jabatan</th>
                <th>Tanggal Masuk</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($employees as $emp)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $emp->nik }}</td>
                    <td>{{ $emp->full_name }}</td>
                    <td>{{ $emp->gender == 'male' ? 'Laki-laki' : ($emp->gender == 'female' ? 'Perempuan' : '-') }}</td>
                    <td>{{ $emp->department->name ?? '-' }}</td>
                    <td>{{ $emp->position->name ?? '-' }}</td>
                    <td>{{ $emp->hire_date ? date('d/m/Y', strtotime($emp->hire_date)) : '-' }}</td>
                    <td>
                        <span class="badge badge-{{ $emp->status }}">
                            {{ $emp->status == 'active' ? 'Aktif' : ($emp->status == 'resigned' ? 'Resigned' : 'Tidak Aktif') }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" style="text-align:center;color:#999;">Tidak ada data karyawan.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan ini digenerate otomatis oleh PayrollPro pada {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>
