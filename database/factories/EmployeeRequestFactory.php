<?php

namespace Database\Factories;

use App\Models\EmployeeRequest;
use Illuminate\Database\Eloquent\Factories\Factory;


// Lets this factory select existing rows from the employees table for:
// employee_requests.author_id
// employee_requests.assignee_id
use App\Models\Employee;

// Lets this factory select an existing row from the request_statuses table for:
// employee_requests.status_id
use App\Models\RequestStatus;
use Illuminate\Support\Str;

/**
 * @extends Factory<EmployeeRequest>
 */
class EmployeeRequestFactory extends Factory
{

    public function definition(): array
    {

        static $employeeIds;
        static $statusIds;

        $employeeIds ??= Employee::query()->pluck('id')->all();
        $statusIds ??= RequestStatus::query()->pluck('id')->all();
        return [
            // Generate a unique request number for employee_requests.number.
            'number' => 'REQ-' . Str::ulid(),

            // Select an existing employees.id for the employee who created the request.
            'author_id' => fake()->randomElement($employeeIds),

            // Select an existing employees.id for the employee assigned to handle the request.
            'assignee_id' => fake()->randomElement($employeeIds),

            // Generate the request text stored in employee_requests.description.
            'description' => fake()->sentence(),

            // Generate both past and future deadlines so we also have overdue requests.
            'deadline' => fake()->dateTimeBetween('-6 months', '+6 months'),

            // Select an existing request_statuses.id for the request's current status.
            'status_id' => fake()->randomElement($statusIds),
        ];
    }
}
