<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilChange extends Model
{
    protected $fillable = [
        'vehicle_id',
        'oil_type_id',
        'date',
        'mileage_at_change',
        'filter_changed',
        'oil_quantity_used',
        'unit',
        'oil_quantity_liters',
        'cost',
        'notes',
        'expected_change_date', // ← الحقل الجديد
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function oilType()
    {
        return $this->belongsTo(OilType::class);
    }
}
