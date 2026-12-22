<?php

namespace Database\Seeders;

use App\Models\GpaType;
use Illuminate\Database\Seeder;

class GpaTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GpaType::factory()->count(4)->create();
    }
}
