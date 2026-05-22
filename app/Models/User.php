<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'branch_id',        // ← مهم جداً
        'gender_scope',     // ← تمت إضافته الآن
        'assigned_stages',
        'assigned_grades',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',

        // 🔥 مهم جداً — يجعل JSON يتحول تلقائياً إلى array
        'assigned_stages' => 'array',
        'assigned_grades' => 'array',
    ];

    // 🔥 علاقة المستخدم مع الفرع
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }
}
