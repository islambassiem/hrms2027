<?php

namespace App\Actions\Tables\Religion;

use App\Concerns\Validation\ReligionValidationRules;
use App\Data\ReligionData;
use App\Models\Religion;
use Illuminate\Support\Facades\Validator;

class CreateReligionAction
{
    use ReligionValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public ReligionData $data
    ) {
        //
    }

    public function handle(): Religion
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return Religion::query()->create($payload);
    }
}
