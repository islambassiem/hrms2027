<?php

namespace Database\Factories;

use App\Concerns\GeneratesArabicText;
use App\Enums\LeaveDayBasisEnum;
use App\Enums\LeaveTypeMethodEnum;
use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveType>
 */
class LeaveTypeFactory extends Factory
{
    use GeneratesArabicText;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_en' => fake()->word(),
            'name_ar' => $this->arabicWord(),
            'method' => fake()->randomElement(LeaveTypeMethodEnum::cases())->value,
            'day_basis' => fake()->randomElement(LeaveDayBasisEnum::cases())->value,
            'days_per_event' => fake()->numberBetween(3, 120),
        ];
    }
}
