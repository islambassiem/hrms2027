<?php

namespace App\Actions\Tables\StudyType;

use App\Concerns\Validation\StudyTypeValidationRules;
use App\Data\StudyTypeData;
use App\Models\StudyType;
use Illuminate\Support\Facades\Validator;

class CreateStudyTypeAction
{
    use StudyTypeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public StudyTypeData $data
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

        return StudyType::query()->create($payload);
    }
}
