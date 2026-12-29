<?php

namespace App\Actions\ShortLeave;

use App\Concerns\Validation\ShortLeaveRequestValidationRules;
use App\Data\ShortLeaveRequestData;
use App\Models\ShortLeaveRequest;
use Illuminate\Support\Facades\Validator;

class CreateShortLeaveRequestAction
{
    use ShortLeaveRequestValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public ShortLeaveRequestData $data
    ) {
        //
    }

    public function handle(): ShortLeaveRequest
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return ShortLeaveRequest::query()->create($payload);
    }
}
