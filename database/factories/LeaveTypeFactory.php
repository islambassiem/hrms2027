<?php

namespace Database\Factories;

use App\Concerns\GeneratesSingleWord;
use App\Enums\LeaveDayBasisEnum;
use App\Enums\LeaveTypeMethodEnum;
use App\Models\LeaveType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<LeaveType>
 */
class LeaveTypeFactory extends Factory
{
    use GeneratesSingleWord;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_en' => $this->englishWord(),
            'name_ar' => $this->arabicWord(),
            'method' => fake()->randomElement(LeaveTypeMethodEnum::cases())->value,
            'day_basis' => fake()->randomElement(LeaveDayBasisEnum::cases())->value,
            'days_per_event' => fake()->numberBetween(3, 120),
        ];
    }
}
