<?php

namespace App\Models\Supplies;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class StockIssuance extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'issuance_no',
        'warehouse_id',
        'issued_by',
        'approved_by',
        'released_by',
        'issuance_date',
        'issued_to',
        'designation',
        'purpose',
        'status',
        'remarks',
        'approved_at',
        'released_at',
    ];

    protected $casts = [
        'issuance_date' => 'date',
        'approved_at' => 'datetime',
        'released_at' => 'datetime',
    ];

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    public function issuedBy()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function releasedBy()
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    public function items()
    {
        return $this->hasMany(StockIssuanceItem::class, 'stock_issuance_id');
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
