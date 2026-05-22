<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripStudent extends Model
{
    protected $fillable = [
        'trip_id',
        'student_id',
    ];

    // 🔗 الرحلة
    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }

    // 🔗 الطالب
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
