<?php

namespace App\Data;

use App\Enums\WorkflowStatusEnum;
use Spatie\LaravelData\Data;

class WorkflowActionData extends Data
{
    public function __construct(
        public int $workflow_step_id,
        public string $actionable_type,
        public int $actionable_id,
        public int $actor_id,
        public int $role_id,
        public WorkflowStatusEnum $action,
        public ?string $comment,
    ) {}
}
