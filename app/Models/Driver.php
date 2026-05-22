<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'id_expiry_date',
        'license_number',
        'license_expiry_date',
        'operation_card_expiry',   // ← الحقل الجديد هنا
        'driver_image',
        'nationality',
        'birth_date',
        'join_date',
        'status',
        'notes',
    ];

    /**
     * علاقة السائق مع المركبات
     * سائق واحد → عدة مركبات
     */
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }

    /**
     * علاقة السائق مع الرحلات
     */
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * علاقة السائق مع المخالفات
     */
    public function violations()
    {
        return $this->hasMany(Violation::class);
    }

    /**
     * علاقة السائق مع الصيانة
     */
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ⭐ علاقة المرفقات الخاصة بالسائق
    |--------------------------------------------------------------------------
    */
    public function documents()
    {
        return $this->hasMany(\App\Models\Document::class, 'related_id')
                    ->where('type', 'driver');
    }
}
