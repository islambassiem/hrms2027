<?php

namespace App\Actions\Tables\EducationalSublevel;

use App\Concerns\Validation\EducationalSublevelValidationRules;
use App\Data\EducationalSublevelData;
use App\Models\EducationalSublevel;
use Illuminate\Support\Facades\Validator;

class UpdateEducationalSublevelAction
{
    use EducationalSublevelValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public EducationalSublevelData $data,
        public EducationalSublevel $level
    ) {
        //
    }

    public function handle(): EducationalSublevel
    {
        Validator::make(
            $this->data->toArray(),
            $this->updateRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->level->update($payload);

        return $this->level;
    }
}
