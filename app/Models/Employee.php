<?php

namespace App\Models;

use App\Concerns\HasLocalizedName;
use App\Concerns\HasUserStamps;
use App\Enums\OrganizationalUnitTypeEnum;
use Database\Factories\EmployeeFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    /** @use HasFactory<EmployeeFactory> */
    use HasFactory;

    use HasLocalizedName;
    use HasUserStamps;

    protected function casts(): array
    {
        return [
            'date_of_birth' => 'immutable_datetime',
            'joining_date' => 'immutable_datetime',
            'resignation_date' => 'immutable_datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Gender, $this>
     */
    public function gender(): BelongsTo
    {
        return $this->belongsTo(Gender::class);
    }

    /**
     * @return BelongsTo<MaritalStatus, $this>
     */
    public function maritalStatus(): BelongsTo
    {
        return $this->belongsTo(MaritalStatus::class);
    }

    /**
     * @return BelongsTo<Religion, $this>
     */
    public function religion(): BelongsTo
    {
        return $this->belongsTo(Religion::class);
    }

    /**
     * @return BelongsTo<Country, $this>
     */
    public function nationality(): BelongsTo
    {
        return $this->belongsTo(Country::class, 'nationality_id');
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<OrganizationalUnit, $this>
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(OrganizationalUnit::class)
            ->where('type', OrganizationalUnitTypeEnum::DEPARTMENT->value);
    }

    /**
     * @return BelongsToMany<Organization, $this>
     */
    public function organizations(): BelongsToMany
    {
        return $this->belongsToMany(Organization::class)
            ->withPivot(['id', 'start_date', 'end_date', 'created_by', 'updated_by'])
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<Organization, $this>
     */
    public function activeOrganization(): BelongsToMany
    {
        return $this->organizations()
            ->wherePivotNull('end_date');
    }

    /**
     * @return BelongsToMany<Designation, $this>
     */
    public function designations(): BelongsToMany
    {
        return $this->belongsToMany(Designation::class)
            ->withPivot(['id', 'start_date', 'end_date', 'created_by', 'updated_by'])
            ->withTimestamps();
    }

    /**
     * @return BelongsToMany<Designation, $this>
     */
    public function designation(): BelongsToMany
    {
        return $this->designations()
            ->wherePivotNull('end_date');
    }

    /**
     * @return HasMany<EmployeeAnnualLeaveEntitlement, $this>
     */
    public function annualLeaveEntitlement(): HasMany
    {
        return $this->hasMany(EmployeeAnnualLeaveEntitlement::class)
            ->whereNull('effective_to');
    }
}
