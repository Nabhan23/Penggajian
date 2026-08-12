<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceExport implements FromQuery, WithHeadings, WithMapping
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate = null, $endDate = null)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function query()
    {
        $query = Attendance::with(['employee', 'employee.department', 'employee.position']);
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('date', [$this->startDate, $this->endDate]);
        }
        return $query;
    }

    public function headings(): array
    {
        return ['NIK', 'Nama Karyawan', 'Tanggal', 'Jam Masuk', 'Jam Keluar', 'Status', 'Keterangan', 'Lokasi'];
    }

    public function map($attendance): array
    {
        $statusLabels = [
            'present' => 'Hadir',
            'permit' => 'Izin',
            'sick' => 'Sakit',
            'absent' => 'Alpha',
        ];
        return [
            $attendance->employee->nik,
            $attendance->employee->full_name,
            $attendance->date->format('d/m/Y'),
            $attendance->check_in ?? '-',
            $attendance->check_out ?? '-',
            $statusLabels[$attendance->status] ?? ucfirst($attendance->status),
            $attendance->notes ?? '-',
            $attendance->location ?? '-',
        ];
    }
}
