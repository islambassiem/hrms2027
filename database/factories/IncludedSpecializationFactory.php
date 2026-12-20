<?php

namespace Database\Factories;

use App\Models\IncludedSpecialization;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IncludedSpecialization>
 */
class IncludedSpecializationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_en' => fake()->word(),
            'name_ar' => fake()->word(),
        ];
    }
}
