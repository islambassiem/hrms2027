<?php

namespace App\Actions\Tables\Category;

use App\Concerns\Validation\CategoryValidationRules;
use App\Data\CategoryData;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;

class CreateCategoryAction
{
    use CategoryValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public CategoryData $data
    ) {
        //
    }

    public function handle(): Category
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        return Category::query()->create($payload);
    }
}
