<?php

namespace Database\Factories;

use App\Concerns\GeneratesArabicText;
use App\Models\Speciality;
use App\Models\SpecialityCategory;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Speciality>
 */
class SpecialityFactory extends Factory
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
            'category_id' => SpecialityCategory::factory(),
        ];
    }
}
