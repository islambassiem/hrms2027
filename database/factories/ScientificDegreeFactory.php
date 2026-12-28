<?php

namespace Database\Factories;

use App\Concerns\GeneratesSingleWord;
use App\Models\ScientificDegree;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScientificDegree>
 */
class ScientificDegreeFactory extends Factory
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
