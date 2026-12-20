<?php

namespace App\Actions\Tables\SpecialityCategory;

use App\Concerns\Validation\SpecialityCategoryValidationRules;
use App\Data\SpecialityCategoryData;
use App\Models\SpecialityCategory;
use Illuminate\Support\Facades\Validator;

class CreateSpecialityCategoryAction
{
    use SpecialityCategoryValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public SpecialityCategoryData $data
    ) {
        //
    }

    public function handle(): SpecialityCategory
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return SpecialityCategory::query()->create($payload);
    }
}
