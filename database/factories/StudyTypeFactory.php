<?php

namespace Database\Factories;

use App\Concerns\GeneratesSingleWord;
use App\Models\StudyType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyType>
 */
class StudyTypeFactory extends Factory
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
        ];
    }
}
