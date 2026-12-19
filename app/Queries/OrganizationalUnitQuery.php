<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<OrganizationalUnit>
 */
class OrganizationalUnitQuery implements QueryInterface
{
    public function query(): Builder
    {
        return OrganizationalUnit::query()
            ->orderBy('sort_order');
    }

    /**
     * @return Builder<OrganizationalUnit>
     */
    public function departments(): Builder
    {
        return $this->byType(OrganizationalUnitTypeEnum::DEPARTMENT);
    }

    /**
     * @return Builder<OrganizationalUnit>
     */
    public function colleges(): Builder
    {
        return $this->byType(OrganizationalUnitTypeEnum::COLLEGE);
    }

    /**
     * @return Builder<OrganizationalUnit>
     */
    public function committees(): Builder
    {
        return $this->byType(OrganizationalUnitTypeEnum::COMMITTEE);
    }

    /**
     * @return Builder<OrganizationalUnit>
     */
    public function units(): Builder
    {
        return $this->byType(OrganizationalUnitTypeEnum::UNIT);
    }

    /**
     * @return Builder<OrganizationalUnit>
     */
    private function byType(OrganizationalUnitTypeEnum $type): Builder
    {
        return $this->query()
            ->where('type', $type->value);
    }
}
