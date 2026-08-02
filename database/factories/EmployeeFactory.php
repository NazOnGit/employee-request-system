<?php

/**
 * EmployeeSeeder asks for 1000 employees
 * An EmployeeFactory is a blueprint for generating one fake employee or in the case of EmployeeSeeder, it asks for 1000 employees so EmployeeFactory generates that.
 */

namespace Database\Factories;

use App\Models\Employee;

/**
 * Import Laravel's base Factory class.
 * EmployeeFactory inherits from this class,
 * allowing Laravel to generate fake Employee data.
 */

use Illuminate\Database\Eloquent\Factories\Factory;

use App\Models\Department;
use App\Models\Position;

/**
 * Blueprint for generating fake Employee model data.
 */
class EmployeeFactory extends Factory
{
    /**
     * Generate the data for one fake employee.
     *
     * The EmployeeSeeder will call this method repeatedly
     * when creating multiple employees.
     */
    public function definition(): array
    {
        return [
            // Return the column values for one employee row.
            //
            // Each array key must match a column
            // in the employees table.

            // Generate a fake full name for the employees.full_name column.
            'full_name' => fake()->name(),

            // Pick an existing department ID for the employees.department_id foreign key.
            'department_id' => Department::query()->inRandomOrder()->value('id'),

            // Pick an existing position ID for the employees.position_id foreign key.
            'position_id' => Position::query()->inRandomOrder()->value('id'),
        ];
    }
}
