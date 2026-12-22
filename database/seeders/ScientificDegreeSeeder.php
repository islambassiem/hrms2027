<?php

namespace Database\Seeders;

use App\Models\ScientificDegree;
use Illuminate\Database\Seeder;

class ScientificDegreeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ScientificDegree::factory()->count(10)->create();
    }
}
