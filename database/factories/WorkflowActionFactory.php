<?php

namespace Database\Factories;

use App\Enums\WorkflowStatusEnum;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\WorkflowAction;
use App\Models\WorkflowStep;
use Illuminate\Database\Eloquent\Factories\Factory;
use Spatie\Permission\Models\Role;

/**
 * @extends Factory<WorkflowAction>
 */
class WorkflowActionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $role = Role::query()->first() ?? Role::query()
            ->create([
                'name' => fake()->lexify('??????????'),
                'guard_name' => 'web',
            ]);

        $actionable_types = [
            LeaveRequest::class,
        ];

        return [
            'workflow_step_id' => WorkflowStep::factory(),
            'actionable_type' => fake()->randomElement($actionable_types),
            'actionable_id' => fake()->randomNumber(1, 1000),
            'actor_id' => Employee::factory(),
            'role_id' => $role->id,
            'action' => fake()->randomElement(WorkflowStatusEnum::cases()),
            'comment' => fake()->optional()->sentence(),
        ];
    }
}
