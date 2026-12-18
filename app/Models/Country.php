<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\CountryFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    /** @use HasFactory<CountryFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;
}
