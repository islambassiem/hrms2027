<?php

namespace App\Actions\Tables\Gender;

use App\Concerns\Validation\GenderValidationRules;
use App\Data\GenderData;
use App\Models\Gender;
use Illuminate\Support\Facades\Validator;

class UpdateGenderAction
{
    use GenderValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly GenderData $data,
        public readonly Gender $gender
    ) {
        //
    }

    public function handle(): Gender
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->gender->update($payload);

        return $this->gender;
    }
}
