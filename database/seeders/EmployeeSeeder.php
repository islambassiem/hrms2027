<?php

namespace Database\Seeders;

use App\Actions\AssignEmployeeToOrganizationAction;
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

        foreach ($employees as $employee) {
            resolve(AssignEmployeeToOrganizationAction::class, [
                'employee' => $employee,
                'organization' => Organization::query()->find($organizations->random()),
                'start_date' => CarbonImmutable::today(),
            ])->handle();
        }
    }
}
