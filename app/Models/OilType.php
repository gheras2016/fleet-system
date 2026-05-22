<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OilType extends Model
{
    protected $fillable = [
        'name',
        'liter_per_barrel',
    ];

    public function oilChanges()
    {
        return $this->hasMany(OilChange::class);
    }

    public function stock()
    {
        return $this->hasMany(OilStock::class);
    }
}
