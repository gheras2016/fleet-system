<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripVehicle extends Model
{
    protected $fillable = [
        'trip_id',
        'vehicle_id',
        'driver_id',
        'supervisor_id',
        'students_count',
        'stage',
        'grade',
        'notes',
    ];

    // 🔗 الرحلة
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    // 🔗 المركبة
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    // 🔗 السائق
    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    // 🔗 المشرف
    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class);
    }
}
