<?php

namespace App\Actions\Tables\Category;

use App\Actions\DeleteModelAction;
use App\Models\Category;

class DeleteCategoryAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public Category $category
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
