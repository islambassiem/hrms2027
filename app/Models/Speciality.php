<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use Database\Factories\SpecialityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Speciality extends Model
{
    /** @use HasFactory<SpecialityFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;

    /**
     * @return BelongsTo<SpecialityCategory, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(SpecialityCategory::class);
    }
}
