<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\QualificationGradeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QualificationGrade extends Model
{
    /** @use HasFactory<QualificationGradeFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
