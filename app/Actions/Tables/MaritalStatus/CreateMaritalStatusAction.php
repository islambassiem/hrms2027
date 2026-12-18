<?php

namespace App\Actions\Tables\MaritalStatus;

use App\Concerns\Validation\MaritalStatusValidationRules;
use App\Data\MaritalStatusData;
use App\Models\MaritalStatus;
use Illuminate\Support\Facades\Validator;

class CreateMaritalStatusAction
{
    use MaritalStatusValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public MaritalStatusData $data
    ) {
        //
    }

    public function handle(): MaritalStatus
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules()
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return MaritalStatus::query()->create($payload);
    }
}
