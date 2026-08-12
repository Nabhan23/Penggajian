<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalarySlip extends Model
{
    protected $fillable = ['payroll_id', 'slip_number', 'file_path', 'is_sent', 'sent_at'];

    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'is_sent' => 'boolean',
        ];
    }

    public function payroll(): BelongsTo
    {
        return $this->belongsTo(Payroll::class);
    }
}
