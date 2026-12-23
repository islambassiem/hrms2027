<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use App\Enums\FamilyRelationshipEnum;
use Database\Factories\DependentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dependent extends Model
{
    /** @use HasFactory<DependentFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;

    protected function casts()
    {
        return [
            'date_of_birth' => 'immutable_datetime',
            'relationship' => FamilyRelationshipEnum::class,
        ];
    }

    /**
     * @return BelongsTo<Employee, $this>
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
