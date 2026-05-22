<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilStock extends Model
{
    protected $table = 'oil_stock';

    protected $fillable = [
        'oil_type_id',
        'quantity_liters',
        'purchase_cost',   // ← تمت الإضافة
        'source',
        'notes',
    ];

    public function oilType()
    {
        return $this->belongsTo(OilType::class);
    }
}
