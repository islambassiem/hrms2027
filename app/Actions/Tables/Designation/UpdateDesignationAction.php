<?php

namespace App\Actions\Tables\Designation;

use App\Concerns\Validation\DesignationValidationRules;
use App\Data\DesignationData;
use App\Models\Designation;
use Illuminate\Support\Facades\Validator;

class UpdateDesignationAction
{
    use DesignationValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public DesignationData $data,
        public Designation $designation
    ) {
        //
    }

    public function handle(): Designation
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->designation->update($payload);

        return $this->designation;
    }
}
