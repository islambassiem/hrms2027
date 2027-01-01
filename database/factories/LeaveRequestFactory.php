<?php

namespace Database\Factories;

use App\Enums\WorkflowStatusEnum;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveRequest>
 */
class LeaveRequestFactory extends Factory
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
            'leave_type_id' => LeaveType::factory(),
            'start_date' => $startDate = CarbonImmutable::parse(fake()->date()),
            'end_date' => $endDate = $startDate->addDays(fake()->numberBetween(1, 30)),
            'total_days' => $startDate->diff($endDate)->days,
            'event_date' => fake()->boolean() ? CarbonImmutable::parse(fake()->date()) : null,
            'status' => fake()->randomElement(WorkflowStatusEnum::cases()),
            'reason' => fake()->optional()->sentence(),
        ];
    }
}
