<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'branch_id',
        'plate_number',
        'model',
        'year',
        'chassis_number',
        'license_number',
        'license_expiry_date',
        'current_mileage',
        'purchase_date',
        'status',

        'driver_id',
        'supervisor_id',
        'cost_center_id',

        'operational_number',
        'periodic_inspection',
        'insurance_expiry',
        'operation_card_expiry',

        'capacity',
    ];

    /*
    |--------------------------------------------------------------------------
    |  type = alias لـ model
    |--------------------------------------------------------------------------
    */
    public function getTypeAttribute()
    {
        return $this->attributes['model'] ?? null;
    }

    public function setTypeAttribute($value)
    {
        $this->attributes['model'] = $value;
    }

    /*
    |--------------------------------------------------------------------------
    | العلاقات الأساسية
    |--------------------------------------------------------------------------
    */

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function costCenter()
    {
        return $this->belongsTo(CostCenter::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /*
    |--------------------------------------------------------------------------
    | علاقات إضافية
    |--------------------------------------------------------------------------
    */

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class);
    }

    public function oilChanges()
    {
        return $this->hasMany(OilChange::class);
    }

    public function carWashes()
    {
        return $this->hasMany(CarWash::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ⭐ العلاقة الجديدة مع الطلاب (many-to-many)
    |--------------------------------------------------------------------------
    */
    public function students()
    {
        return $this->belongsToMany(Student::class, 'student_vehicle')
                    ->withPivot('type') // go | return | both
                    ->withTimestamps();
    }

    /*
    |--------------------------------------------------------------------------
    | علاقة الرحلات
    |--------------------------------------------------------------------------
    */
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    /*
    |--------------------------------------------------------------------------
    | ⭐ علاقة المرفقات الخاصة بالمركبة
    |--------------------------------------------------------------------------
    */
    public function documents()
    {
        return $this->hasMany(\App\Models\Document::class, 'related_id')
                    ->where('type', 'vehicle');
    }
}
