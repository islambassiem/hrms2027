<?php

namespace App\Models;

use App\Concerns\HasUserStamps;
use Database\Factories\SickLeaveCycleFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SickLeaveCycle extends Model
{
    /** @use HasFactory<SickLeaveCycleFactory> */
    use HasFactory;

    use HasUserStamps;

    protected function casts(): array
    {
        return [
            'starts_on' => 'immutable_datetime',
            'ends_on' => 'immutable_datetime',
        ];
    }
}
