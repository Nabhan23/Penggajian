<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Notification extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'data',
        'link',
        'read_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeRecent(Builder $query): Builder
    {
        return $query->latest();
    }

    public function markAsRead(): void
    {
        $this->update(['read_at' => now()]);
    }

    /**
     * Get notification display configuration (icon, color, bg, title, text).
     */
    public function getConfigAttribute(): array
    {
        $data = $this->data ?? [];

        return match($this->type) {
            'leave_applied' => [
                'icon' => 'bi-calendar-plus',
                'color' => '#10b981',
                'bg' => '#f0fdf4',
                'title' => 'Cuti Baru',
                'text' => ($data['employee_name'] ?? 'Karyawan').' mengajukan '.($data['type'] == 'annual' ? 'Cuti Tahunan' : ($data['type'] == 'sick' ? 'Cuti Sakit' : 'Cuti Pribadi')),
            ],
            'leave_approved' => [
                'icon' => 'bi-check-circle',
                'color' => '#10b981',
                'bg' => '#f0fdf4',
                'title' => 'Cuti Disetujui',
                'text' => 'Pengajuan cuti Anda telah disetujui',
            ],
            'leave_rejected' => [
                'icon' => 'bi-x-circle',
                'color' => '#ef4444',
                'bg' => '#fef2f2',
                'title' => 'Cuti Ditolak',
                'text' => 'Pengajuan cuti Anda ditolak'.(!empty($data['rejection_reason']) ? ': '.$data['rejection_reason'] : ''),
            ],
            'payroll_paid' => [
                'icon' => 'bi-cash-stack',
                'color' => '#059669',
                'bg' => '#ecfdf5',
                'title' => 'Gaji Dibayar',
                'text' => 'Gaji periode '.sprintf('%02d', $data['month'] ?? 1).'/'.($data['year'] ?? now()->year).' telah dibayarkan',
            ],
            'payroll_generated' => [
                'icon' => 'bi-gear-wide-connected',
                'color' => '#4f46e5',
                'bg' => '#eef2ff',
                'title' => 'Penggajian Digenerate',
                'text' => 'Penggajian periode '.sprintf('%02d', $data['month'] ?? 1).'/'.($data['year'] ?? now()->year).' berhasil digenerate',
            ],
            'attendance_updated' => [
                'icon' => 'bi-calendar-check',
                'color' => '#d97706',
                'bg' => '#fffbeb',
                'title' => 'Absensi Diperbarui',
                'text' => 'Status absensi Anda tanggal '.($data['date'] ?? '-').' diubah menjadi '.($data['status_label'] ?? $data['status'] ?? '-'),
            ],
            default => [
                'icon' => 'bi-bell',
                'color' => '#6b7280',
                'bg' => '#f9fafb',
                'title' => 'Notifikasi',
                'text' => '',
            ],
        };
    }
}
