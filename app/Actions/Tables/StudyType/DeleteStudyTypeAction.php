<?php

namespace App\Actions\Tables\StudyType;

use App\Actions\DeleteModelAction;
use App\Models\StudyType;

class DeleteStudyTypeAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public StudyType $type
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
