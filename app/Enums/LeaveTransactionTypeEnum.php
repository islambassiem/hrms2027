<?php

namespace App\Enums;

enum LeaveTransactionTypeEnum: string
{
    case OPENING = 'opening';

    case ACCRUAL = 'accrual';

    case USAGE = 'usage';

    case REVERSAL = 'reversal';

    case ADJUSTMENT = 'adjustment';

    case ENCASHMENT = 'encashment';

    case FORFEIT = 'forfeit';
}
