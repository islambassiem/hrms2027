<?php

namespace Database\Seeders;

use App\Models\Workflow;
use App\Models\WorkflowStep;
use Illuminate\Database\Seeder;

class WorkflowStepSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $workflowIds = Workflow::query()->pluck('id');

        WorkflowStep::factory()->count(50)->create([
            'workflow_id' => fn () => $workflowIds->random(),
        ]);
    }
}
