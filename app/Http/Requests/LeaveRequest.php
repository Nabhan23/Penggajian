<?php

namespace App\Http\Requests;

use App\Models\Leave;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class LeaveRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'nullable|exists:employees,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'type' => 'nullable|string|max:100',
            'attachment' => 'nullable|file|max:2048',
            'rejection_reason' => 'nullable|string',
            'approved_by' => 'nullable|exists:users,id',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->input('type') !== 'annual') {
                return;
            }

            // Skip if main date validations already failed
            if ($validator->errors()->has('start_date') || $validator->errors()->has('end_date')) {
                return;
            }

            // Determine employee ID
            $employeeId = $this->input('employee_id');
            if (!$employeeId && $this->user() && $this->user()->employee) {
                $employeeId = $this->user()->employee->id;
            }

            if (!$employeeId) {
                return;
            }

            $startDate = Carbon::parse($this->input('start_date'));
            $endDate = Carbon::parse($this->input('end_date'));
            $requestedDays = $startDate->diffInDays($endDate) + 1;
            $remaining = Leave::getAnnualLeaveRemaining($employeeId);

            if ($requestedDays > $remaining) {
                $validator->errors()->add('type', 'Cuti tahunan tidak mencukupi. Sisa: ' . $remaining . ' hari, yang diajukan: ' . $requestedDays . ' hari.');
            }
        });
    }
}
