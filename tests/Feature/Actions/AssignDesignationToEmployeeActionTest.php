<?php

use App\Actions\AssignDesignationToEmployeeAction;
use App\Models\Designation;
use App\Models\Employee;
use Carbon\CarbonImmutable;

it('assigns employee to an organization when they do not have one', function (): void {
    $employee = Employee::factory()->create();
    $designation = Designation::factory()->create();
    $start_date = CarbonImmutable::today();

    resolve(AssignDesignationToEmployeeAction::class, [
        'employee' => $employee,
        'designation' => $designation,
        'start_date' => $start_date,
    ])->handle();

    $assignment = $employee->designation()->first()?->pivot;

    expect($assignment->employee_id)->toBe($employee->id)
        ->and($assignment->designation_id)->toBe($designation->id)
        ->and($assignment->start_date)->tobe($start_date->toDateString());

});

it('assigns employee to an organization and closes the current assignment', function (): void {
    $employee = Employee::factory()->create();
    $currentDesignation = Designation::factory()->create();
    $newDesignation = Designation::factory()->create();
    $start_date = CarbonImmutable::today();

    $employee->designations()->attach(
        $currentDesignation->id,
        [
            'start_date' => CarbonImmutable::parse(fake()->date()),
        ]
    );

    $oldAssignmentId = $employee->designation()->first()?->pivot->id;

    resolve(AssignDesignationToEmployeeAction::class, [
        'employee' => $employee,
        'designation' => $newDesignation,
        'start_date' => $start_date,
    ])->handle();

    $oldAssignment = $employee->designations()
        ->wherePivot('id', $oldAssignmentId)
        ->first()?->pivot;

    $newAssignment = $employee->designation()->first()?->pivot;
    // dd($employee);
    expect($newAssignment->employee_id)->toBe($employee->id)
        ->and($oldAssignment->end_date)->toBe($start_date->subDay()->toDateString())
        ->and($newAssignment->designation_id)->toBe($newDesignation->id)
        ->and($newAssignment->start_date)->toBe($start_date->toDateString());
});
