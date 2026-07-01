<?php

namespace App\Models\Supplies;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StockReturnItem extends Model
{
    protected $fillable = [
        'stock_return_id',
        'supply_item_id',
        'quantity_returned',
        'condition',
        'remarks',
    ];

    protected $casts = [
        'quantity_returned' => 'integer',
    ];

    public function stockReturn()
    {
        return $this->belongsTo(StockReturn::class, 'stock_return_id');
    }

    public function supplyItem()
    {
        return $this->belongsTo(SupplyItem::class, 'supply_item_id');
    }

    protected static function booted(): void
    {
        static::creating(function ($returnitem) {
            if (empty($returnitem->uuid)) {
                $returnitem->uuid = (string) Str::uuid();
            }
        });
    }
}
