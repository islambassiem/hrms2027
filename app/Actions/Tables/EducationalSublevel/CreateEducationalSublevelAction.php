<?php

namespace App\Actions\Tables\EducationalSublevel;

use App\Concerns\Validation\EducationalSublevelValidationRules;
use App\Data\EducationalSublevelData;
use App\Models\EducationalSublevel;
use Illuminate\Support\Facades\Validator;

class CreateEducationalSublevelAction
{
    use EducationalSublevelValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public EducationalSublevelData $data
    ) {
        //
    }

    public function handle(): EducationalSublevel
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return EducationalSublevel::query()->create($payload);
    }
}
