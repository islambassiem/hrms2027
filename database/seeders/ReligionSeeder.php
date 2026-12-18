<?php

namespace Database\Seeders;

use App\Models\Religion;
use Illuminate\Database\Seeder;

class ReligionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $genders = [
            [
                'name_en' => 'Muslim',
                'name_ar' => 'مسلم',
            ],
            [
                'name_en' => 'Non Muslim',
                'name_ar' => 'غير مسلم',
            ],
        ];

        foreach ($genders as $gender) {
            Religion::query()->create($gender);
        }
    }
}
