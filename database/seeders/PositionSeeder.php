<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

// The seeder uses this model to insert rows
// into the positions table.
use App\Models\Position;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Position::create([
            'name' => 'Developer',
        ]);

        Position::create([
            'name' => 'Manager',
        ]);

        Position::create([
            'name' => 'Accountant',
        ]);

        Position::create([
            'name' => 'Support Specialist',
        ]);

        Position::create([
            'name' => 'Sales Specialist',
        ]);
    }
}
