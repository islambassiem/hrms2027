<?php

namespace Database\Factories;

use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizationalUnit>
 */
class OrganizationalUnitFactory extends Factory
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
            'type' => fake()->randomElement(OrganizationalUnitTypeEnum::cases()),
            'parent_id' => fake()->optional()->randomElement([]),
        ];
    }
}
