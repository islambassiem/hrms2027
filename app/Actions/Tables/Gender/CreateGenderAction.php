<?php

namespace App\Actions\Tables\Gender;

use App\Concerns\Validation\GenderValidationRules;
use App\Data\GenderData;
use App\Models\Gender;
use Illuminate\Support\Facades\Validator;

class CreateGenderAction
{
    use GenderValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly GenderData $data
    ) {
        //
    }

    public function handle(): Gender
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return Gender::query()->create($payload);
    }
}
