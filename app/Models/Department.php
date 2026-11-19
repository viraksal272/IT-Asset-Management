<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * An organisational unit that hardware can be checked out to.
 *
 * Deleting a department cascades to its assignment history; the physical
 * asset rows are not affected.
 */
class Department extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'floor',
    ];

    /**
     * All checkout transactions addressed to this department.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class, 'department_id');
    }
}
