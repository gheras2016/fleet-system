<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'license_number',
        'license_expiry_date',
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
     * علاقة السائق مع الرحلات (إن وجدت)
     * سائق واحد → عدة رحلات
     */
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    /**
     * علاقة السائق مع المخالفات (إن وجدت)
     * سائق واحد → عدة مخالفات
     */
    public function violations()
    {
        return $this->hasMany(Violation::class);
    }

    /**
     * علاقة السائق مع الصيانة (إن وجدت)
     * سائق واحد → عدة سجلات صيانة
     */
    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }
}
