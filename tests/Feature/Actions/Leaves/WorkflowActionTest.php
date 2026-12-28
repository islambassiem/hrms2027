<?php

use App\Actions\Workflow\CreateWorkflowActionAction;
use App\Actions\Workflow\UpdateWorkflowActionAction;
use App\Data\WorkflowActionData;
use App\Models\User;
use App\Models\WorkflowAction;
use Illuminate\Validation\ValidationException;

it('creates a workflow action model', function (): void {
    $payload = WorkflowAction::factory()->make();

    $created = resolve(CreateWorkflowActionAction::class, [
        'data' => WorkflowActionData::from($payload),
    ])->handle();

    expect($created)
        ->toBeInstanceOf(WorkflowAction::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to create workflow action with invalid data', function (array $overrides): void {
    $payload = WorkflowAction::factory()->make($overrides);

    expect(fn () => resolve(CreateWorkflowActionAction::class, [
        'data' => WorkflowActionData::from($payload),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid data');

dataset('invalid data', [
    ...invalidForeignId('workflow_step_id'),
    'invalid actionable model' => [
        ['actionable_type' => User::class],
    ],
    ...invalidForeignId('actionable_type'),
    ...invalidForeignId('actor_id'),
    ...invalidForeignId('role_id'),
    ...invalidString('comment', max: 255, required: false),
]);

it('updates a workflow action', function (): void {
    $payload = WorkflowAction::factory()->make();

    $updated = resolve(UpdateWorkflowActionAction::class, [
        'data' => WorkflowActionData::from($payload),
        'action' => WorkflowAction::factory()->create(),
    ])->handle();

    expect($updated)
        ->toBeInstanceOf(WorkflowAction::class)
        ->exists->toBeTrue()
        ->getAttributes()->toMatchArray($payload->getAttributes());
});

it('fails to update workflow action with invalid data', function (array $overrides): void {
    $payload = WorkflowAction::factory()->make($overrides);

    expect(fn () => resolve(UpdateWorkflowActionAction::class, [
        'data' => WorkflowActionData::from($payload),
        'action' => WorkflowAction::factory()->create(),
    ])->handle())->toThrow(ValidationException::class);
})->with('invalid data');
