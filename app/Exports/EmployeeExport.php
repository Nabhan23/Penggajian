<?php

namespace App\Exports;

use App\Models\Employee;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EmployeeExport implements FromQuery, WithHeadings, WithMapping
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
        $query = Employee::with(['department', 'position']);
        if ($this->startDate && $this->endDate) {
            $query->whereBetween('hire_date', [$this->startDate, $this->endDate]);
        }
        return $query;
    }

    public function headings(): array
    {
        return ['NIK', 'Nama', 'Jenis Kelamin', 'Tempat Lahir', 'Tanggal Lahir', 'Alamat', 'No HP', 'Email', 'Tanggal Masuk', 'Status', 'Departemen', 'Jabatan', 'Gaji Pokok'];
    }

    public function map($employee): array
    {
        return [
            $employee->nik,
            $employee->full_name,
            ucfirst($employee->gender),
            $employee->birth_place,
            $employee->birth_date?->format('d/m/Y'),
            $employee->address,
            $employee->phone,
            $employee->email,
            $employee->hire_date?->format('d/m/Y'),
            ucfirst($employee->status),
            $employee->department->name ?? '-',
            $employee->position->name ?? '-',
            number_format($employee->base_salary, 2),
        ];
    }
}
