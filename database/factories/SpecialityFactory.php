<?php

namespace Database\Factories;

use App\Models\Speciality;
use App\Models\SpecialityCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Speciality>
 */
class SpecialityFactory extends Factory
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
            'category_id' => SpecialityCategory::factory(),
        ];
    }
}
