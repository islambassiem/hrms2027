<?php

namespace App\Concerns\Validation;

use App\Enums\ShortLeaveRequestTypeEnum;
use App\Enums\WorkflowStatusEnum;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait ShortLeaveRequestValidationRules
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function createRules()
    {
        return [
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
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
            'status' => ['required', 'string', Rule::enum(WorkflowStatusEnum::class)],
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    private function baseRules()
    {
        return [
            'type' => ['required', 'string', Rule::enum(ShortLeaveRequestTypeEnum::class)],
            'date' => ['required', 'date'],
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after:from'],
        ];
    }
}
