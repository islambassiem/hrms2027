<?php

namespace App\Actions\Tables\Speciality;

use App\Concerns\Validation\SpecialityValidationRules;
use App\Data\SpecialityData;
use App\Models\Speciality;
use Illuminate\Support\Facades\Validator;

class CreateSpecialityAction
{
    use SpecialityValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public SpecialityData $data
    ) {
        //
    }

    public function handle(): Speciality
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return Speciality::query()->create($payload);
    }
}
