<?php

namespace Database\Factories;

use App\Concerns\GeneratesArabicText;
use App\Models\IncludedSpecialization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IncludedSpecialization>
 */
class IncludedSpecializationFactory extends Factory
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
        ];
    }
}
