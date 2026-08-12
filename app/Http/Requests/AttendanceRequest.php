<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'check_in' => !empty($this->check_in) ? $this->check_in : null,
            'check_out' => !empty($this->check_out) ? $this->check_out : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'date' => 'required|date',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i',
            'status' => 'required|in:present,permit,sick,absent',
            'notes' => 'nullable|string',
            'location' => 'nullable|string|max:255',
        ];
    }
}
