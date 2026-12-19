<?php

namespace Database\Seeders;

use App\Models\SpecialNeed;
use Illuminate\Database\Seeder;

class SpecialNeedSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SpecialNeed::factory()->count(5)->create();
    }
}
