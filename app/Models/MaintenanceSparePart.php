<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceSparePart extends Model
{
    protected $fillable = [
        'maintenance_id',
        'spare_part_id',
        'external_name',
        'quantity_used',
        'unit_price',
        'total_price',
        'source_type',
    ];

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class);
    }

    public function sparePart()
    {
        return $this->belongsTo(SparePart::class);
    }
}
