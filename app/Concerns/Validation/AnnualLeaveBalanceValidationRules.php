<?php

namespace App\Concerns\Validation;

use Illuminate\Contracts\Validation\ValidationRule;

trait AnnualLeaveBalanceValidationRules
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
            'balance' => ['required', 'decimal:0,4'],
        ];
    }
}
