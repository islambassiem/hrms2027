<?php

namespace App\Actions\Tables\Country;

use App\Concerns\Validation\CountryValidationRules;
use App\Data\CountryData;
use App\Models\Country;
use Illuminate\Support\Facades\Validator;

class CreateCountryAction
{
    use CountryValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public CountryData $data
    ) {
        //
    }

    public function handle(): Country
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules()
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return Country::query()->create($payload);
    }
}
