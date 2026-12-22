<?php

namespace App\Actions\Tables\IncludedSpecialization;

use App\Actions\DeleteModelAction;
use App\Models\IncludedSpecialization;

class DeleteIncludedSpecializationAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public IncludedSpecialization $specilaization
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->specilaization,
        ])->handle();
    }
}
