<?php

namespace App\Actions\Tables\Qualification;

use App\Concerns\Validation\QualificationValidationRules;
use App\Data\QualificationData;
use App\Models\Qualification;
use Illuminate\Support\Facades\Validator;

class CreateQualificationAction
{
    use QualificationValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public QualificationData $data
    ) {
        //
    }

    public function handle(): Qualification
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return Qualification::query()->create($payload);
    }
}
