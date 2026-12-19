<?php

namespace App\Actions\Tables\SpecialNeed;

use App\Concerns\Validation\SpecialNeedValidationRules;
use App\Data\SpecialNeedData;
use App\Models\SpecialNeed;
use Illuminate\Support\Facades\Validator;

class UpdateSpecialNeedAction
{
    use SpecialNeedValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public SpecialNeedData $data,
        public SpecialNeed $need
    ) {
        //
    }

    public function handle(): SpecialNeed
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules()
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        $this->need->update($payload);

        return $this->need;
    }
}
