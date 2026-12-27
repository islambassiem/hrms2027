<?php

namespace Database\Factories;

use App\Models\AnnualLeaveBalance;
use App\Models\Employee;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AnnualLeaveBalance>
 */
class AnnualLeaveBalanceFactory extends Factory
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
            'balance' => fake()->numberBetween(0, 30),
        ];
    }
}
