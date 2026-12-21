<?php

namespace App\Actions\Tables\Employee;

use App\Concerns\Validation\EmployeeValidationRules;
use App\Data\EmployeeData;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;

class CreateEmployeeAction
{
    use EmployeeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public EmployeeData $data
    ) {
        //
    }

    public function handle(): Employee
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> */
        $payload = $this->data->toArray();

        return Employee::query()->create($payload);

    }
}
