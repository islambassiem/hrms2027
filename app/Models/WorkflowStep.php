<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\WorkflowStepFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WorkflowStep extends Model
{
    /** @use HasFactory<WorkflowStepFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
