<?php

namespace Database\Seeders;

use App\Models\LeaveTransaction;
use Illuminate\Database\Seeder;

class LeaveTransactionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        LeaveTransaction::factory()->count(500)->create();
    }
}
