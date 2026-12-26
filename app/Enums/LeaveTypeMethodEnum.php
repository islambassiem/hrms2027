<?php

namespace App\Enums;

enum LeaveTypeMethodEnum: string
{
    case ACCRUAL = 'accrual';

    case TIERED = 'tiered';

    case PER_EVENT = 'per_event';

    case UNPAID = 'unpaid';
}
