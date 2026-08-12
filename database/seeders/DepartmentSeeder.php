<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::create(['name' => 'HRD', 'description' => 'Human Resource Department']);
        Department::create(['name' => 'IT', 'description' => 'Information Technology']);
        Department::create(['name' => 'Finance', 'description' => 'Keuangan dan Akuntansi']);
        Department::create(['name' => 'Marketing', 'description' => 'Pemasaran dan Penjualan']);
        Department::create(['name' => 'Operasional', 'description' => 'Operasional Perusahaan']);
    }
}
