<?php

namespace App\Models;

use App\Concerns\HasUserStamps;
use App\Enums\ShortLeaveRequestTypeEnum;
use App\Enums\WorkflowStatusEnum;
use Database\Factories\ShortLeaveRequestFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShortLeaveRequest extends Model
{
    /** @use HasFactory<ShortLeaveRequestFactory> */
    use HasFactory;

    use HasUserStamps;

    protected function casts(): array
    {
        return [
            'type' => ShortLeaveRequestTypeEnum::class,
            'date' => 'immutable_datetime',
            'from' => 'immutable_datetime',
            'to' => 'immutable_datetime',
            'status' => WorkflowStatusEnum::class,
        ];
    }

    /** @return BelongsTo<Employee, $this> */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
