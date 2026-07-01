<?php

namespace App\Models\Supplies;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class StockTransaction extends Model
{
    protected $fillable = [
        'warehouse_id',
        'supply_item_id',
        'performed_by',
        'transaction_type',
        'quantity',
        'balance_before',
        'balance_after',
        'reference_type',
        'reference_id',
        'remarks',
        'transacted_at',
    ];

    protected static function booted(): void
    {
        static::creating(function ($transaction) {
            if (empty($transaction->uuid)) {
                $transaction->uuid = (string) Str::uuid();
            }
        });
    }
}
