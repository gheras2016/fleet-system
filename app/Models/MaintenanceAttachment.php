<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MaintenanceAttachment extends Model
{
    protected $fillable = [
        'maintenance_id',
        'file_path',
        'file_name',
        'file_type',
    ];

    public function maintenance()
    {
        return $this->belongsTo(Maintenance::class);
    }
}
