<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * One checkout transaction that links an Asset to a Department and employee.
 *
 * Rows are append-only history: a return is recorded by updating the existing
 * row (status = Returned, return_date set) rather than deleting it, so the
 * audit trail of who held which hardware is preserved.
 */
class AssetAssignment extends Model
{
    use HasFactory;

    /** Status of an equipment checkout that has not been returned yet. */
    public const STATUS_ASSIGNED = 'Assigned';

    /** Status of an equipment checkout that has been returned. */
    public const STATUS_RETURNED = 'Returned';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'asset_id',
        'department_id',
        'employee_name',
        'assigned_date',
        'return_date',
        'status',
        'notes',
    ];

    /**
     * Date casting so views can format assigned/return dates consistently.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'assigned_date' => 'date',
            'return_date' => 'date',
        ];
    }

    /**
     * The hardware asset that was checked out.
     */
    public function asset(): BelongsTo
    {
        return $this->belongsTo(Asset::class, 'asset_id');
    }

    /**
     * The department the employee belongs to at checkout time.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Whether this checkout is still open (hardware not yet returned).
     */
    public function isActive(): bool
    {
        return $this->status === self::STATUS_ASSIGNED;
    }
}
