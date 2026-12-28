<?php

namespace App\Concerns\Validation;

use App\Enums\WorkflowStatusEnum;
use App\Models\WorkflowAction;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait WorkflowActionValidationRules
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
            'workflow_step_id' => ['required', 'integer', 'exists:workflow_steps,id'],
            'actionable_type' => ['required', 'string', 'max:255', Rule::in(WorkflowAction::ACTIONABLE_TYPES)],
            'actionable_id' => ['required', 'integer'],
            'actor_id' => ['required', 'integer', 'exists:employees,id'],
            'role_id' => ['required', 'integer', 'exists:roles,id'],
            'action' => ['required', Rule::enum(WorkflowStatusEnum::class)],
            'comment' => ['nullable', 'string', 'min:2', 'max:255'],
        ];
    }
}
