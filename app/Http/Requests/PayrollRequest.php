<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'employee_id' => 'required|exists:employees,id',
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2099',
            'status' => 'required|in:draft,processed,paid',
            'allowances' => 'nullable|array',
            'allowances.*.allowance_id' => 'required_with:allowances|exists:allowances,id',
            'allowances.*.amount' => 'required_with:allowances|numeric|min:0',
            'deductions' => 'nullable|array',
            'deductions.*.deduction_id' => 'required_with:deductions|exists:deductions,id',
            'deductions.*.amount' => 'required_with:deductions|numeric|min:0',
            'bonus_total' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'bpjs' => 'nullable|numeric|min:0',
        ];
    }
}
