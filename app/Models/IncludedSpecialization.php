<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\IncludedSpecializationFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncludedSpecialization extends Model
{
    /** @use HasFactory<IncludedSpecializationFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
