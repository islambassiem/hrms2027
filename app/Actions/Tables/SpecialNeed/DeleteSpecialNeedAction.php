<?php

namespace App\Actions\Tables\SpecialNeed;

use App\Actions\DeleteModelAction;
use App\Models\SpecialNeed;

class DeleteSpecialNeedAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public SpecialNeed $need
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->need,
        ])->handle();
    }
}
