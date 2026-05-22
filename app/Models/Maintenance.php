<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    protected $fillable = [
        'vehicle_id',
        'status',
        'type',
        'problem_description',
        'diagnosis',
        'work_done',
        'labor_cost',
        'external_cost',
        'spare_parts_cost',
        'total_cost',
        'requested_at',
        'completed_at',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'completed_at' => 'datetime',
        'labor_cost' => 'decimal:2',
        'external_cost' => 'decimal:2',
        'spare_parts_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
    ];

    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /*
    |--------------------------------------------------------------------------
    | العلاقة الصحيحة مع جدول maintenance_spare_parts
    |--------------------------------------------------------------------------
    |
    | كل صيانة لديها عدة سجلات في جدول maintenance_spare_parts
    | لذلك العلاقة هي hasMany وليست belongsToMany
    |
    */
    public function spareParts()
    {
        return $this->hasMany(MaintenanceSparePart::class, 'maintenance_id');
    }

    /*
    |--------------------------------------------------------------------------
    | المرفقات
    |--------------------------------------------------------------------------
    */
    public function attachments()
    {
        return $this->hasMany(MaintenanceAttachment::class, 'maintenance_id');
    }
}
