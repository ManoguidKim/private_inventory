<?php

namespace App\Models\Supplies;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SupplyItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'category_id',
        'item_code',
        'name',
        'brand',
        'caliber',
        'bullet_type',
        'grain',
        'unit_of_measure',
        'rounds_per_unit',
        'reorder_level',
        'unit_cost',
        'description',
        'image_path',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'unit_cost' => 'decimal:2',
        'grain' => 'integer',
        'rounds_per_unit' => 'integer',
        'reorder_level' => 'integer',
    ];

    protected static function booted(): void
    {
        static::creating(function ($item) {
            if (empty($item->uuid)) {
                $item->uuid = (string) Str::uuid();
            }
        });
    }

    public function category()
    {
        return $this->belongsTo(SupplyCategory::class, 'category_id');
    }

    public function stocks()
    {
        return $this->hasMany(WarehouseStock::class);
    }
}
