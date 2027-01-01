<?php

namespace App\Models;

use App\Concerns\HasUserStamps;
use App\Enums\LeaveTransactionTypeEnum;
use Database\Factories\LeaveTransactionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveTransaction extends Model
{
    /** @use HasFactory<LeaveTransactionFactory> */
    use HasFactory;

    use HasUserStamps;

    protected function casts(): array
    {
        return [
            'entry_type' => LeaveTransactionTypeEnum::class,
            'transaction_date' => 'immutable_datetime',
        ];
    }
}
