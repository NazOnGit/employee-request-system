<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RequestStatus extends Model
{
    /**
     * Columns that may be filled using seeder RequestStatus::create([...]).
     * 
     * $fillable tells Laravel that values may be inserted into the name and code columns through create()
     */
    protected $fillable = [
        'name',
        'code',
    ];


    /** 
     * HAS MANY RELATIONSHIP
     *
     * One row in the request_statuses table can be referenced by many
     * rows in the employee_requests table.
     *
     * Example:
     * request_statuses
     * id = 2 (In Progress)
     *
     * employee_requests
     * Request #1 -> status_id = 2
     * Request #7 -> status_id = 2
     * Request #15 -> status_id = 2
     *
     * This works because in the employee_requests migration we created:
     *
     * $table->foreignId('status_id')->constrained('request_statuses');
     *
     * Laravel matches:
     * request_statuses.id → employee_requests.status_id
     *
     * It returns every matching row from the employee_requests table.
     */
    public function requests(): HasMany
    {
        // $this: means one specific RequestStatus object.
        return $this->hasMany(EmployeeRequest::class);
    }
}
