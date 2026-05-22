<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
        'branch_id',
        'type',
        'gender',      // ← تمت إضافته هنا
        'title',
        'destination',
        'start_time',
        'end_time',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time'   => 'datetime',
    ];

    // 🔗 علاقة مع الفرع
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    // 🔗 المركبات داخل الرحلة
    public function vehicles()
    {
        return $this->hasMany(TripVehicle::class);
    }

    // 🔗 المشرفين الإضافيين
    public function supervisors()
    {
        return $this->hasMany(TripSupervisor::class);
    }

    // 🔗 الطلاب
    public function students()
    {
        return $this->hasMany(TripStudent::class);
    }
}
