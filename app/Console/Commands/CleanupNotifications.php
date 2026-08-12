<?php

namespace App\Console\Commands;

use App\Models\Notification;
use Illuminate\Console\Command;

class CleanupNotifications extends Command
{
    protected $signature = 'notifications:cleanup {--days=30 : Hapus notifikasi yang sudah dibaca lebih dari N hari}';

    protected $description = 'Hapus notifikasi lama yang sudah dibaca';

    public function handle(): int
    {
        $days = (int) $this->option('days');

        $deleted = Notification::whereNotNull('read_at')
            ->where('read_at', '<', now()->subDays($days))
            ->delete();

        $this->info("Berhasil menghapus {$deleted} notifikasi lama (dibaca > {$days} hari).");

        return self::SUCCESS;
    }
}
