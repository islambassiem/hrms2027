<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\ReligionFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Religion extends Model
{
    /** @use HasFactory<ReligionFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
