<?php

namespace App\Actions\Tables\Designation;

use App\Actions\DeleteModelAction;
use App\Models\Designation;

class DeleteDesignationAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public Designation $designation
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->designation,
        ])->handle();
    }
}
