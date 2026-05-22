<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classroom extends Model
{
    protected $fillable = [
        'name',
        'stage',
        'grade',
        'branch_id', // الحقل الصحيح
    ];

    /*
    |--------------------------------------------------------------------------
    | علاقة الفصل مع الفرع
    |--------------------------------------------------------------------------
    */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الفصل مع الطلاب
    |--------------------------------------------------------------------------
    */
    public function students()
    {
        return $this->hasMany(Student::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الفصل مع الغياب
    |--------------------------------------------------------------------------
    */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }
}
