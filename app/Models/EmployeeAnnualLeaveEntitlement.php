<?php

namespace App\Models;

use App\Concerns\HasUserStamps;
use Database\Factories\EmployeeAnnualLeaveEntitlementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAnnualLeaveEntitlement extends Model
{
    /** @use HasFactory<EmployeeAnnualLeaveEntitlementFactory> */
    use HasFactory;

    use HasUserStamps;

    protected function casts(): array
    {
        return [
            'effective_from' => 'immutable_datetime',
            'effective_to' => 'immutable_datetime',
        ];
    }
}
