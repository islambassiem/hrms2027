<?php

namespace App\Actions\Tables\Religion;

use App\Actions\DeleteModelAction;
use App\Models\Religion;

class DeleteReligionAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly Religion $religion,
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->religion,
        ])->handle();
    }
}
