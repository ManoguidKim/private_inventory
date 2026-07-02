<?php

namespace App\Models\Supplies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class StockAdjustment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'adjustment_no',
        'warehouse_id',
        'supply_item_id',
        'requested_by',
        'approved_by',
        'type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'reason',
        'remarks',
        'status',
        'approved_at',
        'rejection_reason',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'quantity_before' => 'integer',
        'quantity_after' => 'integer',
        'approved_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function ($adjustment) {
            if (empty($adjustment->uuid)) {
                $adjustment->uuid = (string) Str::uuid();
            }
        });
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function supplyItem()
    {
        return $this->belongsTo(SupplyItem::class);
    }

    public function requestedBy()
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
