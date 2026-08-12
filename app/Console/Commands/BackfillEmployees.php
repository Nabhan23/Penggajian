<?php

namespace App\Console\Commands;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Console\Command;

class BackfillEmployees extends Command
{
    protected $signature = 'employees:backfill';
    protected $description = 'Create Employee records for existing users who do not have one';

    public function handle(): int
    {
        $users = User::whereDoesntHave('employee')->get();

        if ($users->isEmpty()) {
            $this->info('✅ Semua user sudah memiliki Employee record.');
            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($users as $user) {
            Employee::create([
                'user_id' => $user->id,
                'nik' => 'EMP' . str_pad($user->id, 4, '0', STR_PAD_LEFT),
                'full_name' => $user->name,
                'email' => $user->email,
                'hire_date' => now()->toDateString(),
                'status' => 'active',
                'base_salary' => 0,
            ]);
            $count++;
        }

        $this->info("✅ Berhasil membuat {$count} Employee record untuk user yang belum memiliki.");

        return Command::SUCCESS;
    }
}
