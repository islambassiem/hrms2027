<?php

namespace Database\Factories;

use App\Concerns\GeneratesSingleWord;
use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\OrganizationalUnit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrganizationalUnit>
 */
class OrganizationalUnitFactory extends Factory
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
            'type' => fake()->randomElement(OrganizationalUnitTypeEnum::cases()),
            'parent_id' => fake()->optional()->randomElement([]),
        ];
    }
}
