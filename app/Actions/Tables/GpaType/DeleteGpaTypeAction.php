<?php

namespace App\Actions\Tables\GpaType;

use App\Actions\DeleteModelAction;
use App\Models\GpaType;

class DeleteGpaTypeAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public GpaType $type
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->type,
        ])->handle();
    }
}
