<?php

namespace App\Enums;

enum ShortLeaveRequestTypeEnum: string
{
    case PERSONAL = 'personal';

    case OVERTIME = 'overtime';

    case BUSINESS = 'business';
}
