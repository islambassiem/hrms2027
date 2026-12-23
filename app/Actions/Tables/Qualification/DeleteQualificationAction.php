<?php

namespace App\Actions\Tables\Qualification;

use App\Actions\DeleteModelAction;
use App\Models\Qualification;

class DeleteQualificationAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public Qualification $qualification
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->qualification,
        ])->handle();
    }
}
