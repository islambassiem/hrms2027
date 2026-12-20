<?php

namespace App\Actions\Tables\GpaType;

use App\Concerns\Validation\GpaTypeValidationRules;
use App\Data\GpaTypeData;
use App\Models\GpaType;
use Illuminate\Support\Facades\Validator;

class CreateGpaTypeAction
{
    use GpaTypeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public GpaTypeData $data
    ) {
        //
    }

    public function handle(): GpaType
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return GpaType::query()->create($payload);
    }
}
