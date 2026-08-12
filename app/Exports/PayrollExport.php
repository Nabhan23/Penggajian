<?php

namespace App\Exports;

use App\Models\Payroll;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PayrollExport implements FromQuery, WithHeadings, WithMapping
{
    protected $month;
    protected $year;

    public function __construct($month = null, $year = null)
    {
        $this->month = $month;
        $this->year = $year;
    }

    public function query()
    {
        $query = Payroll::with(['employee', 'department', 'position']);
        if ($this->month) {
            $query->where('month', $this->month);
        }
        if ($this->year) {
            $query->where('year', $this->year);
        }
        return $query;
    }

    public function headings(): array
    {
        return ['No Slip', 'NIK', 'Nama Karyawan', 'Departemen', 'Jabatan', 'Bulan', 'Tahun', 'Gaji Pokok', 'Tunjangan', 'Bonus', 'Potongan', 'Pajak', 'BPJS', 'Gaji Bersih', 'Status'];
    }

    public function map($payroll): array
    {
        return [
            $payroll->payroll_number,
            $payroll->employee->nik,
            $payroll->employee->full_name,
            $payroll->department->name ?? '-',
            $payroll->position->name ?? '-',
            $payroll->month,
            $payroll->year,
            number_format($payroll->base_salary, 2),
            number_format($payroll->allowance_total, 2),
            number_format($payroll->bonus_total, 2),
            number_format($payroll->deduction_total, 2),
            number_format($payroll->tax, 2),
            number_format($payroll->bpjs, 2),
            number_format($payroll->net_salary, 2),
            ucfirst($payroll->status),
        ];
    }
}
