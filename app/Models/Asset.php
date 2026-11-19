<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A single piece of physical IT hardware tracked by the system.
 *
 * An Asset belongs to exactly one category and one supplier, and owns the
 * full checkout history recorded in {@see AssetAssignment}. The condition and
 * status constants are shared with validation rules and Blade badge helpers so
 * the allowed values are defined in exactly one place.
 */
class Asset extends Model
{
    use HasFactory;

    /** Allowed physical-condition values for the `condition` column. */
    public const CONDITIONS = ['New', 'Good', 'Damaged'];

    /** Allowed lifecycle values for the `status` column. */
    public const STATUSES = ['Deployed', 'In Stock', 'Repairs'];

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'category_id',
        'supplier_id',
        'asset_tag',
        'serial_number',
        'model_name',
        'purchase_cost',
        'purchase_date',
        'photo',
        'condition',
        'status',
    ];

    /**
     * Attribute casting for dates and money.
     *
     * `purchase_date` becomes a Carbon instance so views can call format();
     * `purchase_cost` becomes a two-decimal string, which is safe for display
     * and for SUM() aggregations performed by the database.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'purchase_cost' => 'decimal:2',
            'purchase_date' => 'date',
        ];
    }

    /**
     * The category (e.g. Laptops) this asset belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(AssetCategory::class, 'category_id');
    }

    /**
     * The supplier (vendor) this asset was purchased from.
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class, 'supplier_id');
    }

    /**
     * Every checkout/return transaction recorded for this asset.
     */
    public function assignments(): HasMany
    {
        return $this->hasMany(AssetAssignment::class, 'asset_id');
    }

    /**
     * Current open checkout for this asset, if any.
     *
     * Implemented as a relationship so eager loading can avoid N+1 queries
     * when a list needs to show who currently holds each asset.
     */
    public function activeAssignment(): HasMany
    {
        return $this->assignments()->where('status', 'Assigned');
    }
}
