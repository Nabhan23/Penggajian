<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Deduction;

class DeductionSeeder extends Seeder
{
    public function run(): void
    {
        Deduction::create(['name' => 'BPJS Kesehatan', 'amount' => 150000, 'description' => 'Iuran BPJS Kesehatan', 'is_active' => true]);
        Deduction::create(['name' => 'BPJS Ketenagakerjaan', 'amount' => 50000, 'description' => 'Iuran BPJS Ketenagakerjaan', 'is_active' => true]);
        Deduction::create(['name' => 'Pajak Penghasilan', 'amount' => 750000, 'description' => 'PPh 21', 'is_active' => true]);
        Deduction::create(['name' => 'Keterlambatan', 'amount' => 50000, 'description' => 'Denda keterlambatan', 'is_active' => true]);
    }
}
