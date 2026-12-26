<?php

namespace App\Actions\Leave;

use App\Concerns\Validation\LeaveRequestValidationRules;
use App\Data\LeaveRequestData;
use App\Models\LeaveRequest;
use Illuminate\Support\Facades\Validator;

class UpdateLeaveRequestAction
{
    use LeaveRequestValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public LeaveRequestData $data,
        public LeaveRequest $request,
    ) {
        //
    }

    public function handle(): LeaveRequest
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules($this->data),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        $payload['total_days'] = $this->data->end_date->diff($this->data->start_date)->days + 1;

        $this->request->update($payload);

        return $this->request;
    }
}
