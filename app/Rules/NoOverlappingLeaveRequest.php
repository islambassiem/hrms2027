<?php

namespace App\Rules;

use App\Data\LeaveRequestData;
use App\Models\LeaveRequest;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class NoOverlappingLeaveRequest implements ValidationRule
{
    public function __construct(
        private readonly LeaveRequestData $data,
        private readonly ?LeaveRequest $leaveRequest = null,
    ) {}

    public function validate(
        string $attribute,
        mixed $value,
        Closure $fail
    ): void {

        $query = LeaveRequest::query()
            ->where('employee_id', $this->data->employee_id)
            ->where('start_date', '<=', $this->data->start_date)
            ->where('end_date', '>=', $this->data->end_date);

        // Exclude the current leave request when updating.
        if ($this->leaveRequest !== null) {
            $query->whereKeyNot($this->leaveRequest);
        }

        if ($query->exists()) {
            $fail('You already have a leave request overlapping these dates.');
        }
    }
}
