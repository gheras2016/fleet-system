<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePart extends Model
{
    protected $fillable = [
        'name',
        'part_number',
        'category_id',
        'quantity',
        'min_quantity',
        'unit_price',
        'total_value',
        'location',
    ];

    protected $casts = [
        'quantity'     => 'integer',
        'min_quantity' => 'integer',
        'unit_price'   => 'decimal:2',
        'total_value'  => 'decimal:2',
    ];

    // علاقة التصنيف
    public function category()
    {
        return $this->belongsTo(SparePartCategory::class, 'category_id');
    }

    // علاقة مع قطع الصيانة
    public function maintenanceSpareParts()
    {
        return $this->hasMany(MaintenanceSparePart::class);
    }

    // علاقة جاهزة لحركات المخزون
    public function movements()
    {
        return $this->hasMany(SparePartMovement::class);
    }
}
