<?php

namespace App\Concerns\Validation;

use Illuminate\Contracts\Validation\ValidationRule;

trait EmployeeAnnualLeaveEntitlementValidationRules
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function createRules()
    {
        return [
            ...$this->baseRules(),
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function updateRules()
    {
        return [
            ...$this->baseRules(),
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    private function baseRules()
    {
        return [
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'days_per_year' => ['required', 'numeric', 'min:21', 'max:30'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'reason' => ['nullable', 'string', 'min:2', 'max:255'],
        ];
    }
}
