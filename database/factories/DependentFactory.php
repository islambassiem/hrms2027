<?php

namespace Database\Factories;

use App\Enums\FamilyRelationshipEnum;
use App\Models\Dependent;
use App\Models\Employee;
use App\Models\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Dependent>
 */
class DependentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'employee_id' => Employee::factory(),
            'name_en' => fake()->firstName().' '.fake()->lastName(),
            'name_ar' => fake('ar_SA')->firstName().' '.fake('ar_SA')->lastName(),
            'identification' => fake()->numerify('##########'),
            'gender_id' => Gender::factory(),
            'date_of_birth' => fake()->date(),
            'relationship' => fake()->randomElement(FamilyRelationshipEnum::cases()),
            'has_insurance' => fake()->boolean(),
            'has_ticket' => fake()->boolean(),
        ];
    }
}
