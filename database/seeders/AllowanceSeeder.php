<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Allowance;

class AllowanceSeeder extends Seeder
{
    public function run(): void
    {
        Allowance::create(['name' => 'Tunjangan Jabatan', 'amount' => 1500000, 'description' => 'Tunjangan berdasarkan jabatan', 'is_active' => true]);
        Allowance::create(['name' => 'Tunjangan Transport', 'amount' => 500000, 'description' => 'Tunjangan transportasi harian', 'is_active' => true]);
        Allowance::create(['name' => 'Tunjangan Makan', 'amount' => 400000, 'description' => 'Tunjangan makan harian', 'is_active' => true]);
        Allowance::create(['name' => 'Bonus Kinerja', 'amount' => 1000000, 'description' => 'Bonus bulanan berdasarkan kinerja', 'is_active' => true]);
    }
}
