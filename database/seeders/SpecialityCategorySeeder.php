<?php

namespace Database\Seeders;

use App\Models\SpecialityCategory;
use Illuminate\Database\Seeder;

class SpecialityCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SpecialityCategory::factory()->count(10)->create();
    }
}
