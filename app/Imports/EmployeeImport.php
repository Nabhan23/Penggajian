<?php

namespace App\Imports;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Position;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class EmployeeImport implements ToModel, WithHeadingRow
{
    public function model(array $row)
    {
        $department = null;
        $position = null;

        if (!empty($row['departemen'])) {
            $department = Department::firstOrCreate(
                ['name' => $row['departemen']],
                ['name' => $row['departemen']]
            );
        }

        if (!empty($row['jabatan'])) {
            $position = Position::firstOrCreate(
                ['name' => $row['jabatan']],
                [
                    'name' => $row['jabatan'],
                    'department_id' => $department?->id,
                    'base_salary' => $row['gaji_pokok'] ?? 0,
                ]
            );
        }

        return new Employee([
            'nik' => $row['nik'],
            'full_name' => $row['nama_lengkap'],
            'gender' => $row['jenis_kelamin'],
            'birth_place' => $row['tempat_lahir'],
            'birth_date' => $row['tanggal_lahir'],
            'address' => $row['alamat'],
            'phone' => $row['no_hp'],
            'email' => $row['email'],
            'hire_date' => $row['tanggal_masuk'],
            'status' => $row['status'] ?? 'active',
            'department_id' => $department?->id,
            'position_id' => $position?->id,
            'base_salary' => $row['gaji_pokok'] ?? 0,
        ]);
    }
}
