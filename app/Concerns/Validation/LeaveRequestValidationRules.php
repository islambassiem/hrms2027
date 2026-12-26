<?php

namespace App\Concerns\Validation;

use App\Data\LeaveRequestData;
use App\Enums\WorkflowStatusEnum;
use App\Rules\NoOverlappingLeaveRequest;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;

trait LeaveRequestValidationRules
{
    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function createRules(LeaveRequestData $data): array
    {
        return [
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            ...$this->baseRules($data),
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function updateRules(LeaveRequestData $data): array
    {
        return [
            ...$this->baseRules($data),
        ];
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    private function baseRules(LeaveRequestData $data): array
    {
        return [
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
                new NoOverlappingLeaveRequest(
                    data: $data,
                    leaveRequest: null,
                ),
            ],
            'event_date' => ['nullable', 'date'],
            'status' => ['nullable', Rule::enum(WorkflowStatusEnum::class)],
            'reason' => ['nullable', 'string', 'min:2', 'max:255'],
        ];
    }
}
