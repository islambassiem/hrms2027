<?php

namespace Database\Seeders;

use App\Models\StudyType;
use Illuminate\Database\Seeder;

class StudyTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        StudyType::factory()->count(5)->create();
    }
}
