<?php

namespace App\Models;

use App\Concerns\HasUserStamps;
use Database\Factories\AnnualLeaveBalanceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnualLeaveBalance extends Model
{
    /** @use HasFactory<AnnualLeaveBalanceFactory> */
    use HasFactory;

    use HasUserStamps;

    /**
     * @return BelongsTo<Employee, $this>
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
