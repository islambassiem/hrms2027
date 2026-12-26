<?php

namespace App\Enums;

enum WorkflowStatusEnum: string
{
    case PENDING = 'pending';

    case APPROVED = 'approved';

    case REJECTED = 'rejected';

    case cancelled = 'cancelled';
}
