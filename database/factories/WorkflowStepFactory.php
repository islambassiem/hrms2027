<?php

namespace Database\Factories;

use App\Models\Workflow;
use App\Models\WorkflowStep;
use Illuminate\Database\Eloquent\Factories\Factory;
use Spatie\Permission\Models\Role;

/**
 * @extends Factory<WorkflowStep>
 */
class WorkflowStepFactory extends Factory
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

        return [
            'workflow_id' => Workflow::factory(),
            'name_en' => fake()->word(),
            'name_ar' => fake('ar_SA')->word(),
            'code' => (string) fake()->unique()->randomNumber(5),
            'description' => fake()->sentence(),
            'step_order' => fake()->numberBetween(1, 50),
            'role_id' => $role->id,
        ];
    }
}
