<?php

namespace App\Actions;

use App\Models\Employee;
use App\Models\Organization;
use Carbon\CarbonImmutable;
use DomainException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssignEmployeeToOrganizationAction
{
    public function __construct(
        public Employee $employee,
        public Organization $organization,
        public CarbonImmutable $start_date
    ) {}

    public function handle(): void
    {
        DB::transaction(function (): void {
            $activeOrganization = $this->employee
                ->activeOrganization()
                ->first();

            throw_if($activeOrganization?->is($this->organization), DomainException::class, 'Employee is already assigned to this organization.');

            $userId = Auth::id();

            if ($activeOrganization) {
                $this->employee->organizations()->updateExistingPivot(
                    $activeOrganization->pivot->id,
                    [
                        'end_date' => $this->start_date->subDay()->toDateString(),
                        'created_by' => $userId ?? null,
                        'updated_by' => $userId ?? null,
                    ]
                );
            }

            $this->employee->organizations()->attach(
                $this->organization->id,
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
