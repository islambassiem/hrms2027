<?php

namespace App\Actions\Leave;

use App\Concerns\Validation\SickLeaveCycleValidationRules;
use App\Data\SickLeaveCycleData;
use App\Models\SickLeaveCycle;
use Illuminate\Support\Facades\Validator;

class CreateSickLeaveCycleAction
{
    use SickLeaveCycleValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public SickLeaveCycleData $data
    ) {
        //
    }

    public function handle(): SickLeaveCycle
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return SickLeaveCycle::query()->create($payload);

    }
}
