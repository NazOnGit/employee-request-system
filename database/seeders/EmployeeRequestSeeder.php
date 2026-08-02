<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\EmployeeRequest;

class EmployeeRequestSeeder extends Seeder
{
    /**
     * Populate the employee_requests table with fake request data.
     *
     * EmployeeRequestFactory defines what one fake request looks like.
     * This seeder decides how many requests to generate.
     */
    public function run(): void
    {
        EmployeeRequest::factory()

            // Generate 1,000 fake employee requests.
            ->count(1000)

            // Insert the generated requests into the employee_requests table.
            ->create();
    }
}
