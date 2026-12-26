<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\EmployeeAnnualLeaveEntitlement;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<EmployeeAnnualLeaveEntitlement>
 */
class EmployeeAnnualLeaveEntitlementFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'days_per_year' => fake()->randomElement([21, 30]),
            'effective_from' => $from = CarbonImmutable::parse(fake()->date()),
            'effective_to' => fake()->randomElement([null, $from->addYears(5)]),
            'reason' => fake()->boolean() ? fake()->sentence() : null,
        ];
    }
}
