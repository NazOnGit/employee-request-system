<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    /**
     * Populate the employees table with fake employee data.
     *
     * EmployeeFactory defines what one fake employee looks like.
     * This seeder decides how many employees to generate.
     */
    public function run(): void
    {
        // Use EmployeeFactory to generate fake Employee data.
        Employee::factory()

            // Generate 1,000 Employee objects.
            ->count(1000)

            // Insert all generated employees into the employees table.
            ->create();
    }
}
