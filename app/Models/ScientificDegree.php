<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\ScientificDegreeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ScientificDegree extends Model
{
    /** @use HasFactory<ScientificDegreeFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
