<?php

namespace App\Actions\Tables\Dependent;

use App\Concerns\Validation\DependentValidationRules;
use App\Data\DependentData;
use App\Models\Dependent;
use Illuminate\Support\Facades\Validator;

class CreateDependentAction
{
    use DependentValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public DependentData $data
    ) {
        //
    }

    public function handle(): Dependent
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules()
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return Dependent::query()->create($payload);
    }
}
