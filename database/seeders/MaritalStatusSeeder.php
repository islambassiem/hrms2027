<?php

namespace Database\Seeders;

use App\Models\MaritalStatus;
use Illuminate\Database\Seeder;

class MaritalStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $marital_statuses = [
            [
                'name_en' => 'Single',
                'name_ar' => 'اعزب',
            ],
            [
                'name_en' => 'Married',
                'name_ar' => 'متزوج',
            ],
            [
                'name_en' => 'Other',
                'name_ar' => 'أخري',
            ],
        ];

        foreach ($marital_statuses as $status) {
            MaritalStatus::query()->create($status);
        }
    }
}
