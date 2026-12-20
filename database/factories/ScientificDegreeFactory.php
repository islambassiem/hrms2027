<?php

namespace Database\Factories;

use App\Models\ScientificDegree;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScientificDegree>
 */
class ScientificDegreeFactory extends Factory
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
