<?php

namespace Database\Factories;

use App\Models\Employee;
use App\Models\SickLeaveCycle;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SickLeaveCycle>
 */
class SickLeaveCycleFactory extends Factory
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
            'starts_on' => $startsOn = CarbonImmutable::parse(fake()->dateTimeBetween(now(), '+10 years')),
            'ends_on' => fake()->randomElement([null, $startsOn->addYears(random_int(1, 3))]),
        ];
    }
}
