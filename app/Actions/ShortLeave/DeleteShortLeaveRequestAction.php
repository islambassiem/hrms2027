<?php

namespace App\Actions\ShortLeave;

use App\Actions\DeleteModelAction;
use App\Models\ShortLeaveRequest;

class DeleteShortLeaveRequestAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public ShortLeaveRequest $shortLeave
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->shortLeave,
        ])->handle();
    }
}
