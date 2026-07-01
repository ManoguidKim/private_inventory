<?php

namespace App\Models\Supplies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class StockReturn extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'return_no',
        'warehouse_id',
        'stock_issuance_id',
        'received_by',
        'return_date',
        'remarks',
    ];

    protected static function booted(): void
    {
        static::creating(function ($return) {
            if (empty($return->uuid)) {
                $return->uuid = (string) Str::uuid();
            }
        });
    }

    protected $casts = [
        'return_date' => 'date',
    ];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function stockIssuance()
    {
        return $this->belongsTo(StockIssuance::class, 'stock_issuance_id');
    }

    public function receivedBy()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function items()
    {
        return $this->hasMany(StockReturnItem::class, 'stock_return_id');
    }
}
