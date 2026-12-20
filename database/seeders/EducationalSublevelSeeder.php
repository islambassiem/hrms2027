<?php

namespace Database\Seeders;

use App\Models\EducationalSublevel;
use Illuminate\Database\Seeder;

class EducationalSublevelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        EducationalSublevel::factory()->count(10)->create();
    }
}
