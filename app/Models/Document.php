<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends Model
{
    protected $fillable = [
        'title',
        'type',
        'related_id',
        'related_type',
        'file_path',
        'notes',
        'created_by',
        'memo_date',
    ];

    // المستخدم الذي أنشأ المحضر
    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // علاقة السائق
    public function driver()
    {
        return $this->belongsTo(\App\Models\Driver::class, 'related_id');
    }

    // علاقة المشرف
    public function supervisor()
    {
        return $this->belongsTo(\App\Models\Supervisor::class, 'related_id');
    }

    // علاقة الموظف (لو كان نوع الجهة employee)
    public function employee()
    {
        return $this->belongsTo(\App\Models\User::class, 'related_id');
    }
}
