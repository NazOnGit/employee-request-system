<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * Master seeder which decides what seeder to execute by using php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    // RequestStatusSeeder
    public function run(): void
    {
        // $this refers to the current DatabaseSeeder object.
        // $this->call(...) Run another seeder.
        // RequestStatusSeeder::class tells Laravel exactly which seeder to execute.
        // plain words: From DatabaseSeeder, execute RequestStatusSeeder.
        // flow:
        // php artisan db:seed -> DatabaseSeeder -> $this->call(RequestStatusSeeder::class) -> RequestStatusSeeder -> RequestStatus::create(...) -> request_statuses table
        $this->call(RequestStatusSeeder::class);

        // departments table
        $this->call(DepartmentSeeder::class);

        // positions table
        $this->call(PositionSeeder::class);

        // employees table
        $this->call(EmployeeSeeder::class);

        // employee_request table
        $this->call(EmployeeRequestSeeder::class);

        // 

    }
}
