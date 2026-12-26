<?php

namespace Database\Seeders;

use App\Models\SickLeaveCycle;
use Illuminate\Database\Seeder;

class SickLeaveCycleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SickLeaveCycle::factory()->count(100)->create();
    }
}
