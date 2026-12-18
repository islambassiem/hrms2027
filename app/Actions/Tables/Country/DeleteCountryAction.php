<?php

namespace App\Actions\Tables\Country;

use App\Actions\DeleteModelAction;
use App\Models\Country;

class DeleteCountryAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public readonly Country $country
    ) {
        //
    }

    public function handle(): void
    {
        resolve(DeleteModelAction::class, [
            'model' => $this->country,
        ])->handle();
    }
}
