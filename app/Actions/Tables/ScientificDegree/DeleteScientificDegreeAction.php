<?php

namespace App\Actions\Tables\ScientificDegree;

use App\Actions\DeleteModelAction;
use App\Models\ScientificDegree;

class DeleteScientificDegreeAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public ScientificDegree $degree,
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->degree,
        ])->handle();
    }
}
