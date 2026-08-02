<?php
// WHAT IS A MODEL?
// A model is a PHP class that Laravel uses to work with one database table.
// Laravel says: Whenever I need to work with the departments migration table, I'll use the Department model.
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    /**
     * Columns that may be filled using Department::create([...]).
     */
    protected $fillable = [
        'name',
    ];
    /**
     * Get all employees that belong to this department.
     * a department can have many employees.
     * Laravel automatically links:
     * $this->hasMany(Employee::class);
     * employees.department_id → departments.id
     */
    public function employees(): HasMany
    {
        return $this->hasMany(Employee::class);
    }
}
