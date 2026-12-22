<?php

namespace App\Actions\Tables\IncludedSpecialization;

use App\Concerns\Validation\IncludedSpecializationValidationRules;
use App\Data\IncludedSpecializationData;
use App\Models\IncludedSpecialization;
use Illuminate\Support\Facades\Validator;

class CreateIncludedSpecializationAction
{
    use IncludedSpecializationValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public IncludedSpecializationData $data
    ) {
        //
    }

    public function handle(): IncludedSpecialization
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules()
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return IncludedSpecialization::query()->create($payload);
    }
}
