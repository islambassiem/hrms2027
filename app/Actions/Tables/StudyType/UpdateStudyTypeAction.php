<?php

namespace App\Actions\Tables\StudyType;

use App\Concerns\Validation\StudyTypeValidationRules;
use App\Data\StudyTypeData;
use App\Models\StudyType;
use Illuminate\Support\Facades\Validator;

class UpdateStudyTypeAction
{
    use StudyTypeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public StudyTypeData $data,
        public StudyType $type
    ) {
        //
    }

    public function handle(): StudyType
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->type->update($payload);

        return $this->type;
    }
}
