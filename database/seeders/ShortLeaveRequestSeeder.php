<?php

namespace Database\Seeders;

use App\Models\ShortLeaveRequest;
use Illuminate\Database\Seeder;

class ShortLeaveRequestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ShortLeaveRequest::factory()->count(50)->create();
    }
}
