<?php

namespace App\Actions\Tables\EducationalSublevel;

use App\Actions\DeleteModelAction;
use App\Models\EducationalSublevel;

class DeleteEducationalSublevelAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public EducationalSublevel $level,
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->level,
        ])->handle();
    }
}
