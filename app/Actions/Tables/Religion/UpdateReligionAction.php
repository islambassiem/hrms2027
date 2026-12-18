<?php

namespace App\Actions\Tables\Religion;

use App\Concerns\Validation\ReligionValidationRules;
use App\Data\ReligionData;
use App\Models\Religion;
use Illuminate\Support\Facades\Validator;

class UpdateReligionAction
{
    use ReligionValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly ReligionData $data,
        public readonly Religion $religion
    ) {
        //
    }

    public function handle(): Religion
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->religion->update($payload);

        return $this->religion;
    }
}
