<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('employee_requests', function (Blueprint $table) {
            $table->id();
            $table->string('number')->unique();

            // Creates a column in the employee_requests table: 'author_id'.
            // constrained('employees') links author_id to the primary key of the employees table, which is employees.id.
            $table->foreignId('author_id')
                ->constrained('employees')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // constrained('employees') links assignee_id to the primary key of the employees table, which is employees.id.
            $table->foreignId('assignee_id')
                ->constrained('employees')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->text('description');
            $table->dateTime('deadline');

            $table->foreignId('status_id')
                ->constrained('request_statuses')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_requests');
    }
};
