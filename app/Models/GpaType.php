<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\GpaTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GpaType extends Model
{
    /** @use HasFactory<GpaTypeFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
