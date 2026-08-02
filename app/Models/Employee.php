<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Employee extends Model
{
    use HasFactory;
    /**
     * BELONGS TO RELATIONSHIP:
     * Employee's department.
     * 
     * Laravel links employees.department_id to departments.id.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * BELONGS TO RELATIONSHIP:
     * Employee's position.
     * 
     * Laravel links employees.position_id to positions.id.
     */
    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    /**
     * HAS RELATIONSHIP
     * Requests created by this employee.
     * 
     * By default, Laravel looks for the foreign key employee_id in the employee_requests table.
     * Our table has author_id instead.
     * So we tell Laravel to use author_id to reference employees.id.
     */
    public function authoredRequests(): HasMany
    {
        return $this->hasMany(EmployeeRequest::class, 'author_id');
    }

    /**
     * Requests assigned to this employee.
     */
    public function assignedRequests(): HasMany
    {
        return $this->hasMany(EmployeeRequest::class, 'assignee_id');
    }
}
