<?php

namespace App\Actions\Workflow;

use App\Concerns\Validation\WorkflowActionValidationRules;
use App\Data\WorkflowActionData;
use App\Models\WorkflowAction;
use Illuminate\Support\Facades\Validator;

class UpdateWorkflowActionAction
{
    use WorkflowActionValidationRules;

    /**
     * Create a new class instance.
     */
    public function __construct(
        public WorkflowActionData $data,
        public WorkflowAction $action
    ) {
        //
    }

    public function handle(): WorkflowAction
    {
        Validator::make(
            $this->data->toArray(),
            $this->createRules(),
        )->validate();

        /** @var array<string, mixed> $payload */
        $payload = $this->data->toArray();

        $this->action->update($payload);

        return $this->action;
    }
}
