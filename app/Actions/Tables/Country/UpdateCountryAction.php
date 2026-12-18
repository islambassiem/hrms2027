<?php

namespace App\Actions\Tables\Country;

use App\Concerns\Validation\CountryValidationRules;
use App\Data\CountryData;
use App\Models\Country;
use Illuminate\Support\Facades\Validator;

class UpdateCountryAction
{
    use CountryValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly CountryData $data,
        public readonly Country $country
    ) {
        //
    }

    public function handle(): Country
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules()
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        $this->country->update($payload);

        return $this->country;
    }
}
