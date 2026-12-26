<?php

namespace App\Enums;

enum AnnualLeaveEntitlementReason: string
{
    case CONTRACT = 'contract';

    case UPGRADE = 'upgrade';

    case MANUAL = 'manual';
}
