<?php

namespace Database\Factories;

use App\Models\LeaveType;
use App\Models\LeaveTypeTier;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveTypeTier>
 */
class LeaveTypeTierFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'leave_type_id' => LeaveType::factory(),
            'from_day' => fake()->numberBetween(0, 90),
            'to_day' => fake()->numberBetween(0, 90),
            'pay_percent' => fake()->numberBetween(0, 100),
        ];
    }
}
