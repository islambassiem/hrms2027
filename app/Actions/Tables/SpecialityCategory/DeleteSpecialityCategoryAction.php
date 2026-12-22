<?php

namespace App\Actions\Tables\SpecialityCategory;

use App\Actions\DeleteModelAction;
use App\Models\SpecialityCategory;

class DeleteSpecialityCategoryAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public SpecialityCategory $category
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->category,
        ])->handle();
    }
}
