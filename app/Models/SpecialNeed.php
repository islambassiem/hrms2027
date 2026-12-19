<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\SpecialNeedFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialNeed extends Model
{
    /** @use HasFactory<SpecialNeedFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
