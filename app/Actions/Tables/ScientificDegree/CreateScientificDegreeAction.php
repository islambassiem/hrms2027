<?php

namespace App\Actions\Tables\ScientificDegree;

use App\Concerns\Validation\ScientificDegreeValidationRules;
use App\Data\ScientificDegreeData;
use App\Models\ScientificDegree;
use Illuminate\Support\Facades\Validator;

class CreateScientificDegreeAction
{
    use ScientificDegreeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public ScientificDegreeData $data
    ) {
        //
    }

    public function handle(): ScientificDegree
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return ScientificDegree::query()->create($payload);
    }
}
