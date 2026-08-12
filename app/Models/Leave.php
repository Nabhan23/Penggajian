<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Leave extends Model
{
    protected $fillable = [
        'employee_id', 'start_date', 'end_date', 'reason', 'type',
        'attachment', 'status', 'rejection_reason', 'approved_by',
    ];

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Hitung total hari cuti tahunan yang sudah digunakan (approved + pending) dalam setahun.
     */
    public static function getAnnualLeaveUsed(int $employeeId, ?int $year = null): int
    {
        $year = $year ?: now()->year;

        return self::where('employee_id', $employeeId)
            ->where('type', 'annual')
            ->whereIn('status', ['approved', 'pending'])
            ->whereYear('start_date', $year)
            ->get()
            ->sum(fn($leave) => Carbon::parse($leave->start_date)->diffInDays(Carbon::parse($leave->end_date)) + 1);
    }

    /**
     * Hitung sisa cuti tahunan (max 12 hari).
     */
    public static function getAnnualLeaveRemaining(int $employeeId, ?int $year = null): int
    {
        return max(0, 12 - self::getAnnualLeaveUsed($employeeId, $year));
    }
}
