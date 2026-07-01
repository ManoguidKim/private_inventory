<?php

namespace App\Models\Supplies;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StockIssuanceItem extends Model
{
    protected $fillable = [
        'stock_issuance_id',
        'supply_item_id',
        'quantity_requested',
        'quantity_issued',
    ];

    protected $casts = [
        'quantity_requested' => 'integer',
        'quantity_issued' => 'integer',
    ];

    public function issuance()
    {
        return $this->belongsTo(StockIssuance::class, 'stock_issuance_id');
    }

    public function supplyItem()
    {
        return $this->belongsTo(SupplyItem::class, 'supply_item_id');
    }

    protected static function booted(): void
    {
        static::creating(function ($issuance) {
            if (empty($issuance->uuid)) {
                $issuance->uuid = (string) Str::uuid();
            }
        });
    }
}
