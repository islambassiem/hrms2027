<?php

namespace App\Actions\Tables\ScientificDegree;

use App\Concerns\Validation\ScientificDegreeValidationRules;
use App\Data\ScientificDegreeData;
use App\Models\ScientificDegree;
use Illuminate\Support\Facades\Validator;

class UpdateScientificDegreeAction
{
    use ScientificDegreeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public ScientificDegreeData $data,
        public ScientificDegree $degree
    ) {
        //
    }

    public function handle(): ScientificDegree
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->degree->update($payload);

        return $this->degree;
    }
}
