<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Position extends Model
{
    /**
     * Columns that may be filled using Position::create([...]).
     */
    protected $fillable = [
        'name',
    ];

    /**
     * HAS MANY RELATIONSHIP
     *
     * One row in the positions table can be referenced by many rows in the employees table.
     *
     * This works because the employees migration contains:
     *
     * $table->foreignId('position_id')->constrained();
     *
     * Laravel links:
     * positions.id → employees.position_id
     */
    public function employees(): HasMany
    {
        // For this one position object, return all employee rows whose position_id matches this position’s id.
        // positions
        // id = 1
        // name = Developer
        //
        // employees
        // Ivan  → position_id = 1
        // Anna  → position_id = 1
        // Alex  → position_id = 1
        // 
        // $position->employees
        // returns Ivan, Anna, and Alex.
        return $this->hasMany(Employee::class);
    }
}
