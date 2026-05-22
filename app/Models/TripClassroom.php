<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripClassroom extends Model
{
    protected $fillable = [
        'trip_id',
        'classroom_id',
    ];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}
