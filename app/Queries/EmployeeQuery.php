<?php

namespace App\Queries;

use App\Contracts\QueryInterface;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;

/**
 * @implements QueryInterface<Employee>
 */
class EmployeeQuery implements QueryInterface
{
    public function query(): Builder
    {
        return Employee::query()
            ->orderBy('employee_code');
    }

    /**
     * @param  Builder<Employee>  $query
     */
    #[Scope]
    protected function active(Builder $query): void
    {
        $query->where('is_active', 1);
    }

    /**
     * @param  Builder<Employee>  $query
     */
    #[Scope]
    protected function byGender(Builder $query, int $genderId): void
    {
        $query->where('gender_id', $genderId);
    }

    /**
     * @param  Builder<Employee>  $query
     */
    #[Scope]
    protected function byHead(Builder $query, int $headId): void
    {
        $query->where('head_id', $headId);
    }

    /**
     * @param  Builder<Employee>  $query
     * @param  int[]  $departmentIds
     */
    #[Scope]
    protected function byDepartmentes(Builder $query, array $departmentIds): void
    {
        $query->when(
            $departmentIds !== [],
            fn () => $query->whereIn('department_id', $departmentIds)
        );
    }

    /**
     * @param  Builder<Employee>  $query
     * @param  int[]  $categoryIds
     */
    #[Scope]
    protected function byCategories(Builder $query, array $categoryIds): void
    {
        $query->when(
            $categoryIds !== [],
            fn () => $query->whereIn('department_id', $categoryIds)
        );
    }

    /**
     * @return Builder<Employee>
     */
    public function search(string $search): Builder
    {
        return $this->query()
            ->where(function (Builder $query) use ($search): void {
                $query
                    ->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('name_en', 'like', "%{$search}%")
                    ->orWhere('name_ar', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
    }
}
