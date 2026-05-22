<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'id_number',        // ⭐ تمت إضافته هنا
        'gender',
        'branch_id',
        'stage',
        'grade',
        'district',
        'location_url',
        'join_date',
        'status',
        'subscription_type',
        'guardian_name',
        'relation',
        'father_phone',
        'mother_phone',
        'extra_phone',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | علاقة الطالب مع الفرع
    |--------------------------------------------------------------------------
    */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الطالب مع الباصات (العلاقة الجديدة)
    |--------------------------------------------------------------------------
    */
    public function vehicles()
    {
        return $this->belongsToMany(Vehicle::class, 'student_vehicle')
                    ->withPivot('type') // go | return | both
                    ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الطالب مع الغياب
    |--------------------------------------------------------------------------
    */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الطالب مع الرحلات
    |--------------------------------------------------------------------------
    */
    public function trips()
    {
        return $this->belongsToMany(Trip::class, 'trip_students');
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الطالب مع المرفقات (Documents)
    |--------------------------------------------------------------------------
    */
    public function documents()
    {
        return $this->hasMany(Document::class, 'related_id')
                    ->where('related_type', 'student');
    }
}
