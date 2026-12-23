<?php

namespace Database\Factories;

use App\Models\Country;
use App\Models\EducationalSublevel;
use App\Models\Employee;
use App\Models\GpaType;
use App\Models\IncludedSpecialization;
use App\Models\Qualification;
use App\Models\QualificationGrade;
use App\Models\ScientificDegree;
use App\Models\Speciality;
use App\Models\StudyType;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Qualification>
 */
class QualificationFactory extends Factory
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
            'major_id' => Speciality::factory(),
            'minor_id' => fake()->boolean() ? Speciality::factory() : null,
            'educational_sublevel_id' => fake()->boolean() ? EducationalSublevel::factory() : null,
            'included_specialty_id' => fake()->boolean() ? IncludedSpecialization::factory() : null,
            'institution_name' => fake()->company(),
            'college_name' => fake()->company(),
            'scientific_degree_id' => ScientificDegree::factory(),
            'graduation_date' => CarbonImmutable::parse(fake()->date()),
            'graduation_country_id' => Country::factory(),
            'is_last_qualification' => fake()->boolean(),
            'rating_id' => fake()->boolean() ? QualificationGrade::factory() : null,
            'gpa' => fake()->randomFloat(2, 3, 5),
            'gpa_type_id' => fake()->boolean() ? GpaType::factory() : null,
            'study_type_id' => fake()->boolean() ? StudyType::factory() : null,
            'city' => fake()->optional()->city(),
            'is_authenticated' => fake()->boolean(),
        ];
    }
}
