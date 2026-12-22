<?php

namespace App\Actions\Tables\IncludedSpecialization;

use App\Concerns\Validation\IncludedSpecializationValidationRules;
use App\Data\IncludedSpecializationData;
use App\Models\IncludedSpecialization;
use Illuminate\Support\Facades\Validator;

class UpdateIncludedSpecializationAction
{
    use IncludedSpecializationValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public IncludedSpecializationData $data,
        public IncludedSpecialization $specialization
    ) {
        //
    }

    public function handle(): IncludedSpecialization
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules()
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        $this->specialization->update($payload);

        return $this->specialization;
    }
}
