<?php

namespace Database\Factories;

use App\Concerns\GeneratesArabicText;
use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizationalUnit>
 */
class OrganizationalUnitFactory extends Factory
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
            'type' => fake()->randomElement(OrganizationalUnitTypeEnum::cases()),
            'parent_id' => fake()->optional()->randomElement([]),
        ];
    }
}
