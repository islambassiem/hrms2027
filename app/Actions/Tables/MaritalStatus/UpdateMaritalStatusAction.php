<?php

namespace App\Actions\Tables\MaritalStatus;

use App\Concerns\Validation\MaritalStatusValidationRules;
use App\Data\MaritalStatusData;
use App\Models\MaritalStatus;
use Illuminate\Support\Facades\Validator;

class UpdateMaritalStatusAction
{
    use MaritalStatusValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public MaritalStatusData $data,
        public MaritalStatus $status
    ) {
        //
    }

    public function handle(): MaritalStatus
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules()
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->status->update($payload);

        return $this->status;
    }
}
