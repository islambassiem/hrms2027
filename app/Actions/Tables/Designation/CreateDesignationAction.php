<?php

namespace App\Actions\Tables\Designation;

use App\Concerns\Validation\DesignationValidationRules;
use App\Data\DesignationData;
use App\Models\Designation;
use Illuminate\Support\Facades\Validator;

class CreateDesignationAction
{
    use DesignationValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public DesignationData $data
    ) {
        //
    }

    public function handle(): Designation
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return Designation::query()->create($payload);
    }
}
