<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SparePartCategory extends Model
{
    protected $fillable = ['name'];

    public function spareParts()
    {
        return $this->hasMany(SparePart::class, 'category_id');
    }
}
