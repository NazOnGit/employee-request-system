<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// The seeder uses this model to insert rows
// into the departments table.
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Department::create([
            'name' => 'IT',
        ]);

        Department::create([
            'name' => 'Human Resources',
        ]);

        Department::create([
            'name' => 'Accounting',
        ]);

        Department::create([
            'name' => 'Sales',
        ]);

        Department::create([
            'name' => 'Support',
        ]);
    }
}
