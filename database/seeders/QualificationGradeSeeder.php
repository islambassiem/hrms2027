<?php

namespace Database\Seeders;

use App\Models\QualificationGrade;
use Illuminate\Database\Seeder;

class QualificationGradeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        QualificationGrade::factory()->count(7)->create();
    }
}
