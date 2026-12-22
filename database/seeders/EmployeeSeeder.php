<?php

namespace Database\Seeders;

use App\Actions\AssignDesignationToEmployeeAction;
use App\Actions\AssignEmployeeToOrganizationAction;
use App\Models\Designation;
use App\Models\Employee;
use App\Models\Organization;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = Employee::factory()->count(300)->create();

        $organizations = Organization::query()->pluck('id');
        $designations = Designation::query()->pluck('id');

        $startDate = CarbonImmutable::today();

        foreach ($employees as $employee) {
            resolve(AssignEmployeeToOrganizationAction::class, [
                'employee' => $employee,
                'organization' => Organization::query()->find($organizations->random()),
                'start_date' => $startDate,
            ])->handle();

            resolve(AssignDesignationToEmployeeAction::class, [
                'employee' => $employee,
                'designation' => Designation::query()->find($designations->random()),
                'start_date' => $startDate,
            ])->handle();
        }
    }
}
