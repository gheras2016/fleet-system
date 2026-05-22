<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripSupervisor extends Model
{
    protected $fillable = [
        'trip_id',
        'supervisor_id',
        'role',
        'name',
        'phone',
    ];

    // 🔗 الرحلة
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    // 🔗 المشرف
    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class);
    }
}
