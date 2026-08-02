<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// Import the RequestStatus model.
// This allows us to write:
// RequestStatus::create(...) instead of: // App\Models\RequestStatus::create(...)
// The seeder uses this model to insert rows
// into the request_statuses table.
use App\Models\RequestStatus;

class RequestStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * A seeder fills an already existing table created in migrations with data.
     */
    public function run(): void
    {
        // Insert one new row into the request_statuses table.
        // Find a row with code = new.
        // If it exists, update its name.
        // If it does not exist, create it.
        RequestStatus::create([
            'name' => 'new',
            'code' => 'new',
        ]);

        RequestStatus::create([
            'name' => 'In Progress',
            'code' => 'in_progress',
        ]);

        RequestStatus::create([
            'name' => 'Completed',
            'code' => 'completed',
        ]);
    }
}
