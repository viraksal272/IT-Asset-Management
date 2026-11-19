<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A vendor that supplies hardware to the organisation.
 *
 * Deleting a supplier cascades to the assets purchased from it at the database
 * level, so remove assets first if their history must be retained.
 */
class Supplier extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'company_name',
        'contact_person',
        'phone',
    ];

    /**
     * All assets purchased from this supplier.
     */
    public function assets(): HasMany
    {
        return $this->hasMany(Asset::class, 'supplier_id');
    }
}
