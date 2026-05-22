<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'supervisor_id',
        'branch_id',
        'classroom_id',
        'date',
        'status',
        'notes',
    ];

    /*
    |--------------------------------------------------------------------------
    | علاقة الغياب مع الطالب
    |--------------------------------------------------------------------------
    */
    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الغياب مع المشرف
    |--------------------------------------------------------------------------
    */
    public function supervisor()
    {
        return $this->belongsTo(Supervisor::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الغياب مع الفرع
    |--------------------------------------------------------------------------
    */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الغياب مع الفصل
    |--------------------------------------------------------------------------
    */
    public function classroom()
    {
        return $this->belongsTo(Classroom::class);
    }
}
