<?php

namespace Database\Factories;

use App\Concerns\GeneratesSingleWord;
use App\Enums\OrganizationalUnitTypeEnum;
use App\Models\Category;
use App\Models\Country;
use App\Models\Employee;
use App\Models\Gender;
use App\Models\MaritalStatus;
use App\Models\OrganizationalUnit;
use App\Models\Religion;
use App\Models\SpecialNeed;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Http\UploadedFile;

/**
 * @extends Factory<Employee>
 */
class EmployeeFactory extends Factory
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
            'user_id' => User::factory(),
            'head_id' => null,
            'employee_code' => fake()->unique()->regexify('50[0-9][0-9]{3}'),

            'first_name_ar' => preg_replace('/[^\p{L}\p{N}\s]/u', '', fake('ar_SA')->firstName()),
            'middle_name_ar' => $this->arabicWord(),
            'third_name_ar' => $this->arabicWord(),
            'last_name_ar' => preg_replace('/[^\p{L}\p{N}\s]/u', '', fake('ar_SA')->lastName()),

            'first_name_en' => fake()->firstName(),
            'middle_name_en' => fake()->optional()->firstName(),
            'third_name_en' => fake()->optional()->firstName(),
            'last_name_en' => preg_replace('/[^\p{L}\p{N}\s]/u', '', fake()->lastName()),

            'gender_id' => Gender::factory(),
            'marital_status_id' => fake()->boolean() ? MaritalStatus::factory() : null,
            'religion_id' => fake()->boolean() ? Religion::factory() : null,
            'nationality_id' => Country::factory(),
            'place_of_birth_id' => fake()->boolean() ? Country::factory() : null,
            'special_need_id' => fake()->boolean() ? SpecialNeed::factory() : null,

            'category_id' => Category::factory(),
            'department_id' => OrganizationalUnit::factory()->state(['type' => OrganizationalUnitTypeEnum::DEPARTMENT->value]),

            'avatar' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('05########'),

            'date_of_birth' => fake()->dateTimeBetween('-60 years', '-18 years'),
            'joining_date' => $joiningDate = CarbonImmutable::parse(fake()->dateTimeBetween(now(), '+10 years')),
            'resignation_date' => fake()->randomElement([null, $joiningDate->addYears(random_int(1, 5))]),

            'home_telephone_number' => fake()->randomElement([null, substr(fake()->phoneNumber(), 0, 15)]),
            'home_country_identity' => fake()->randomElement([null, fake()->numerify('##########')]),

            'is_active' => fake()->boolean(70),
        ];
    }
}
