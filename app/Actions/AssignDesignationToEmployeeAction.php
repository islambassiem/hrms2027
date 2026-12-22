<?php

namespace App\Actions;

use App\Models\Designation;
use App\Models\Employee;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssignDesignationToEmployeeAction
{
    /**
     * Create a new class instance.
     */
    public function __construct(
        public Employee $employee,
        public Designation $designation,
        public CarbonImmutable $start_date
    ) {
        //
    }

    public function handle(): void
    {
        DB::transaction(function (): void {
            $designation = $this->employee
                ->designation()
                ->first();

            throw_if($designation?->is($this->designation), DomainException::class, 'Employee has this designation already.');

            $userId = Auth::id();

            if ($designation) {
                $this->employee->designations()->updateExistingPivot(
                    $designation->pivot->id,
                    [
                        'end_date' => $this->start_date->subDay()->toDateString(),
                        'created_by' => $userId ?? null,
                        'updated_by' => $userId ?? null,
                    ]
                );
            }

            $this->employee->designations()->attach(
                $this->designation->id,
                [
                    'start_date' => $this->start_date->toDateString(),
                    'end_date' => null,
                    'created_by' => $userId ?? null,
                    'updated_by' => $userId ?? null,
                ]
            );
        });
    }
}
