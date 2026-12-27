<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Country>
 */
class CountryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name_en' => preg_replace('/[^a-zA-Z\s]/', '', fake()->country()),
            'name_ar' => preg_replace('/[^\p{L}\p{N}\s]/u', '', fake('ar_SA')->country()),
        ];
    }
}
