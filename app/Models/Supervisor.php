<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supervisor extends Model
{
    protected $fillable = [
        'name',
        'identity_number',
        'phone',
        'branch_id',
        'vehicle_id',
    ];

    /*
    |--------------------------------------------------------------------------
    | علاقة المشرف مع الفرع
    |--------------------------------------------------------------------------
    */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة المشرف مع المركبة
    |--------------------------------------------------------------------------
    */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة المشرف مع الرحلات
    |--------------------------------------------------------------------------
    */
    public function trips()
    {
        return $this->belongsToMany(Trip::class, 'trip_supervisors')
                    ->withPivot(['name', 'phone'])
                    ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة مباشرة مع الجدول الوسيط
    |--------------------------------------------------------------------------
    */
    public function tripSupervisors()
    {
        return $this->hasMany(TripSupervisor::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ⭐ علاقة المشرف مع المرفقات
    |--------------------------------------------------------------------------
    */
    public function documents()
    {
        return $this->hasMany(Document::class, 'related_id')
                    ->where('related_type', 'supervisor');
    }
}
