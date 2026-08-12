<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payroll extends Model
{
    protected $fillable = [
        'payroll_number', 'employee_id', 'department_id', 'position_id',
        'month', 'year', 'base_salary', 'allowance_total', 'bonus_total',
        'deduction_total', 'tax', 'bpjs', 'net_salary', 'status',
        'payment_date', 'notes', 'is_notified', 'notified_at', 'created_by', 'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'is_notified' => 'boolean',
            'notified_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(PayrollDetail::class);
    }

    public function salarySlip(): HasOne
    {
        return $this->hasOne(SalarySlip::class);
    }
}
