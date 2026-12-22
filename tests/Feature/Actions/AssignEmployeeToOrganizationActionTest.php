<?php

use App\Actions\AssignEmployeeToOrganizationAction;
use App\Models\Employee;
use App\Models\Organization;
use Carbon\CarbonImmutable;

it('assigns employee to an organization when they do not have one', function (): void {
    $employee = Employee::factory()->create();
    $organization = Organization::factory()->create();
    $start_date = CarbonImmutable::today();

    resolve(AssignEmployeeToOrganizationAction::class, [
        'employee' => $employee,
        'organization' => $organization,
        'start_date' => $start_date,
    ])->handle();

    $assignment = $employee->activeOrganization()->first()?->pivot;

    expect($assignment->employee_id)->toBe($employee->id)
        ->and($assignment->organization_id)->toBe($organization->id)
        ->and($assignment->start_date)->tobe($start_date->toDateString());

});

it('assigns employee to an organization and closes the current assignment', function (): void {
    $employee = Employee::factory()->create();
    $currentOrgnization = Organization::factory()->create();
    $newOrganization = Organization::factory()->create();
    $start_date = CarbonImmutable::today();

    $employee->organizations()->attach(
        $currentOrgnization->id,
        [
            'start_date' => CarbonImmutable::parse(fake()->date()),
        ]
    );

    $oldAssignmentId = $employee->activeOrganization()->first()?->pivot->id;

    resolve(AssignEmployeeToOrganizationAction::class, [
        'employee' => $employee,
        'organization' => $newOrganization,
        'start_date' => $start_date,
    ])->handle();

    $oldAssignment = $employee->organizations()
        ->wherePivot('id', $oldAssignmentId)
        ->first()?->pivot;

    $newAssignment = $employee->activeOrganization()->first()?->pivot;

    expect($newAssignment->employee_id)->toBe($employee->id)
        ->and($oldAssignment->end_date)->toBe($start_date->subDay()->toDateString())
        ->and($newAssignment->organization_id)->toBe($newOrganization->id)
        ->and($newAssignment->start_date)->toBe($start_date->toDateString());
});
