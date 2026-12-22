<?php

namespace Database\Seeders;

use App\Models\IncludedSpecialization;
use Illuminate\Database\Seeder;

class IncludedSpecializationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        IncludedSpecialization::factory()->count(20)->create();
    }
}
