<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            RolesAndPermissionsSeeder::class,
            GenderSeeder::class,
            CountrySeeder::class,
            MaritalStatusSeeder::class,
            ReligionSeeder::class,
            SpecialNeedSeeder::class,
            CategorySeeder::class,
            OrganizationSeeder::class,
            OrganizationalUnitSeeder::class,
            DesignationSeeder::class,
            EmployeeSeeder::class,
            EducationalSublevelSeeder::class,
            IncludedSpecializationSeeder::class,
            ScientificDegreeSeeder::class,
            QualificationGradeSeeder::class,
            GpaTypeSeeder::class,
            StudyTypeSeeder::class,
            SpecialityCategorySeeder::class,
            QualificationSeeder::class,
            DependentSeeder::class,
            LeaveTypeSeeder::class,
            LeaveTypeTierSeeder::class,
            SickLeaveCycleSeeder::class,
            LeaveRequestSeeder::class,
            LeaveTransactionSeeder::class,
            WorkflowSeeder::class,
            WorkflowStepSeeder::class,
            WorkflowActionSeeder::class,
            ShortLeaveRequestSeeder::class,
        ]);
    }
}
