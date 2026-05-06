<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = [];

    public function subchapter()
    {
        return $this->belongsTo(Subchapter::class);
    }

    public function material()
    {
        return $this->hasOne(Material::class);
    }
}
