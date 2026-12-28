<?php

namespace App\Concerns\Validation;

use App\Enums\LeaveTransactionTypeEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait LeaveTransactionValidationRules
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function createRules(): array
    {
        return [
            ...$this->baseRules(),
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    private function baseRules(): array
    {
        return [
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'leave_request_id' => ['required', 'integer', 'exists:leave_requests,id'],
            'entry_type' => ['required', 'string', Rule::enum(LeaveTransactionTypeEnum::class)],
            'days' => ['required', 'integer'],
            'pay_rate' => ['required', 'numeric', 'min:0', 'max:100'],
            'dedupe_key' => ['required', Rule::unique('leave_transactions', 'dedupe_key')],
            'note' => ['nullable', 'string', 'min:2', 'max:255'],
        ];
    }
}
