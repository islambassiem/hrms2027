<?php

namespace App\Models;

use App\Concerns\HasUserStamps;
use App\Enums\WorkflowStatusEnum;
use Database\Factories\WorkflowActionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowAction extends Model
{
    /** @use HasFactory<WorkflowActionFactory> */
    use HasFactory;

    use HasUserStamps;

    public const array ACTIONABLE_TYPES = [
        LeaveRequest::class,
    ];

    protected function casts(): array
    {
        return [
            'action' => WorkflowStatusEnum::class,
        ];
    }
}
