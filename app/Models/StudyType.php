<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\StudyTypeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StudyType extends Model
{
    /** @use HasFactory<StudyTypeFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
