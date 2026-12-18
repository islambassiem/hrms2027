<?php

namespace Database\Seeders;

use App\Models\Gender;
use Illuminate\Database\Seeder;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genders = [
            [
                'name_en' => 'Male',
                'name_ar' => 'ذكر',
            ],
            [
                'name_en' => 'Female',
                'name_ar' => 'أنثى',
            ],
        ];

        foreach ($genders as $gender) {
            Gender::query()->create($gender);
        }
    }
}
