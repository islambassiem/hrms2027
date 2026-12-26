<?php

namespace Database\Seeders;

use App\Models\LeaveTypeTier;
use Illuminate\Database\Seeder;

class LeaveTypeTierSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LeaveTypeTier::factory()->count(5)->create();
    }
}
