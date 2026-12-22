<?php

namespace App\Actions\Tables\GpaType;

use App\Concerns\Validation\GpaTypeValidationRules;
use App\Data\GpaTypeData;
use App\Models\GpaType;
use Illuminate\Support\Facades\Validator;

class UpdateGpaTypeAction
{
    use GpaTypeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public GpaTypeData $data,
        public GpaType $type
    ) {
        //
    }

    public function handle(): GpaType
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->type->update($payload);

        return $this->type;
    }
}
