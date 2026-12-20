<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\EducationalSublevelFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EducationalSublevel extends Model
{
    /** @use HasFactory<EducationalSublevelFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
