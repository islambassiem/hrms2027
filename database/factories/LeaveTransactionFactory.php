<?php

namespace Database\Factories;

use App\Enums\LeaveTransactionTypeEnum;
use App\Models\Employee;
use App\Models\LeaveRequest;
use App\Models\LeaveTransaction;
use App\Models\LeaveType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveTransaction>
 */
class LeaveTransactionFactory extends Factory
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
            'leave_request_id' => LeaveRequest::factory(),
            'entry_type' => fake()->randomElement(LeaveTransactionTypeEnum::cases()),
            'days' => fake()->boolean() ? fake()->numberBetween(1, 30) : -fake()->numberBetween(1, 30),
            'pay_rate' => fake()->randomElement([0, 50, 75, 100]),
            'transaction_date' => CarbonImmutable::parse(fake()->date()),
            'dedupe_key' => fake()->bothify('??-###-**'),
            'note' => fake()->optional()->sentence(),
        ];
    }
}
