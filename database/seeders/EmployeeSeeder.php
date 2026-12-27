<?php

namespace Database\Seeders;

use App\Actions\AssignDesignationToEmployeeAction;
use App\Actions\AssignEmployeeToOrganizationAction;
use App\Actions\Leave\CreateAnnualLeaveBalaceAction;
use App\Actions\Leave\EmployeeAnualLeaveEntitlementAction;
use App\Data\AnnualLeaveBalanceData;
use App\Data\EmployeeAnualLeaveEntitlementData;
use App\Enums\AnnualLeaveEntitlementReason;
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

            resolve(EmployeeAnualLeaveEntitlementAction::class, [
                'data' => EmployeeAnualLeaveEntitlementData::from([
                    'employee_id' => $employee->id,
                    'days_per_year' => fake()->randomElement([21, 30]),
                    'effective_from' => $startDate,
                    'reason' => AnnualLeaveEntitlementReason::CONTRACT->value,
                ]),
            ])->handle();

            resolve(CreateAnnualLeaveBalaceAction::class, [
                'data' => AnnualLeaveBalanceData::from([
                    'employee_id' => $employee->id,
                    'balance' => (float) fake()->numberBetween(0, 30),
                ]),
            ])->handle();
        }
    }
}
