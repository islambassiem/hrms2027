<?php

namespace App\Actions\Tables\Employee;

use App\Concerns\Validation\EmployeeValidationRules;
use App\Data\EmployeeData;
use App\Models\Employee;
use Illuminate\Support\Facades\Validator;

class UpdateEmployeeAction
{
    use EmployeeValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public EmployeeData $data,
        public Employee $employee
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

        $this->employee->update($payload);

        return $this->employee;
    }
}
