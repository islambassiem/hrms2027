<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\SpecialityCategoryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpecialityCategory extends Model
{
    /** @use HasFactory<SpecialityCategoryFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
