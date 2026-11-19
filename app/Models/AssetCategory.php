<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A hardware classification (Laptops, Monitors, Networking, ...).
 *
 * `expected_lifespan_months` drives replacement planning; deleting a category
 * cascades to its assets at the database level.
 */
class AssetCategory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'expected_lifespan_months',
    ];

    /**
     * All assets classified under this category.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'category_id');
    }
}
