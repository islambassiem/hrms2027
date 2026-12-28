<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\WorkflowAction;
use App\Models\WorkflowStep;
use Illuminate\Database\Seeder;

class WorkflowActionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stepIds = WorkflowStep::query()->pluck('id');
        $employeeIds = Employee::query()->pluck('id');

        WorkflowAction::factory()->count(60)->create([
            'workflow_step_id' => fn () => $stepIds->random(),
            'actor_id' => fn () => $employeeIds->random(),
        ]);
    }
}
