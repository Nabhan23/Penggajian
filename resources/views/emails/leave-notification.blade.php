<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengajuan Cuti Baru</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background-color: #f3f4f6; margin: 0; padding: 0;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #f3f4f6; padding: 20px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08);">
                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #4f46e5, #06b6d4); padding: 30px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 22px; font-weight: 700;">📋 Pengajuan Cuti Baru</h1>
                            <p style="color: rgba(255,255,255,0.85); margin: 6px 0 0 0; font-size: 14px;">Seorang karyawan telah mengajukan cuti</p>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 30px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td style="padding: 0 0 12px 0;">
                                        <table role="presentation" width="100%" cellpadding="8" cellspacing="0" style="background-color: #f9fafb; border-radius: 8px;">
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280; width: 120px;">Karyawan</td>
                                                <td style="font-size: 14px; color: #111827; font-weight: 600;">{{ $leave->employee->full_name ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">NIK</td>
                                                <td style="font-size: 14px; color: #111827;">{{ $leave->employee->nik ?? '-' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Jenis Cuti</td>
                                                <td style="font-size: 14px; color: #111827;">{{ ucfirst($leave->type ?? '-') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Tanggal Mulai</td>
                                                <td style="font-size: 14px; color: #111827;">{{ \Carbon\Carbon::parse($leave->start_date)->format('d/m/Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Tanggal Selesai</td>
                                                <td style="font-size: 14px; color: #111827;">{{ \Carbon\Carbon::parse($leave->end_date)->format('d/m/Y') }}</td>
                                            </tr>
                                            @php
                                                $days = \Carbon\Carbon::parse($leave->start_date)->diffInDays(\Carbon\Carbon::parse($leave->end_date)) + 1;
                                            @endphp
                                            <tr>
                                                <td style="font-size: 13px; color: #6b7280;">Durasi</td>
                                                <td style="font-size: 14px; color: #111827;">{{ $days }} hari</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 8px 0;">
                                        <strong style="font-size: 13px; color: #374151;">Alasan:</strong>
                                        <p style="font-size: 14px; color: #4b5563; margin: 4px 0 0 0; padding: 12px; background-color: #f9fafb; border-radius: 6px; line-height: 1.5;">
                                            {{ $leave->reason }}
                                        </p>
                                    </td>
                                </tr>
                                @if($leave->attachment)
                                <tr>
                                    <td style="padding: 4px 0 0 0;">
                                        <div style="padding: 8px 0;">
                                            <span style="font-size: 13px; color: #374151; font-weight: 600;">📎 Lampiran:</span>
                                            <span style="font-size: 14px; color: #4f46e5;">{{ \Illuminate\Support\Str::after($leave->attachment, 'leaves/') }}</span>
                                        </div>
                                    </td>
                                </tr>
                                @endif
                            </table>
                            <!-- CTA Button -->
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top: 24px;">
                                <tr>
                                    <td align="center">
                                        <a href="{{ route('hrd.leaves.index') }}" style="display: inline-block; background: linear-gradient(135deg, #4f46e5, #6366f1); color: #ffffff; text-decoration: none; padding: 12px 32px; border-radius: 8px; font-size: 14px; font-weight: 600;">
                                            <span style="margin-right: 6px;">👀</span> Lihat Pengajuan
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 16px 30px; text-align: center; border-top: 1px solid #e5e7eb;">
                            <p style="color: #9ca3af; font-size: 11px; margin: 0;">
                                Email ini dikirim otomatis oleh sistem.<br>
                                &copy; {{ date('Y') }} PayrollApp. All rights reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
