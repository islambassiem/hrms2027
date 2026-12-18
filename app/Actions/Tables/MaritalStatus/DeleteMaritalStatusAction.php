<?php

namespace App\Actions\Tables\MaritalStatus;

use App\Actions\DeleteModelAction;
use App\Models\MaritalStatus;

class DeleteMaritalStatusAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public MaritalStatus $status
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->status,
        ])->handle();
    }
}
