<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class EmployeeRequest extends Model
{
    use HasFactory;
    /**
     * BELONGS TO RELATIONSHIP
     * This request belongs to the employee who created it.
     * 
     * By default, Laravel looks for the foreign key employee_id in the employee_requests table.
     * Our table has author_id instead.
     * So we tell Laravel to use author_id to reference employees.id.
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'author_id');
    }

    /**
     * BELONGS TO RELATIONSHIP
     * This request belongs to the employee assigned to handle it.
     * 
     * By default, Laravel looks for the foreign key employee_id
     * in the employee_requests table.
     * Our table has assignee_id instead.
     * So we tell Laravel to use assignee_id to reference employees.id.
     */
    public function assignee(): BelongsTo
    {
        // This request belongs to one employee because that employee has been assigned to handle it.
        return $this->belongsTo(Employee::class, 'assignee_id');
    }


    /**
     * This request belongs to one status.
     */
    public function status(): BelongsTo
    {
        // belongsTo() creates a relationship with another model.
        //
        // A single request belongs to one status.
        //
        // This works because in the employee_requests migration we created:
        //
        // $table->foreignId('status_id')->constrained('request_statuses');
        //
        // The employee_requests table stores the foreign key status_id.
        //
        // We don't pass 'status_id' as the second argument because
        // Laravel automatically expects a foreign key named status_id.
        //
        // Laravel links:
        // employee_requests.status_id → request_statuses.id
        return $this->belongsTo(RequestStatus::class);
    }
}
