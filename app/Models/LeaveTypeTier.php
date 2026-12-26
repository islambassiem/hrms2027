<?php

namespace App\Models;

use Database\Factories\LeaveTypeTierFactory;
use Illuminate\Database\Eloquent\Concerns\HasTimestamps;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LeaveTypeTier extends Model
{
    /** @use HasFactory<LeaveTypeTierFactory> */
    use HasFactory;

    use HasTimestamps;
}
