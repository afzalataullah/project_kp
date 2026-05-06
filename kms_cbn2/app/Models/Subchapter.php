<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subchapter extends Model
{
    protected $guarded = [];

    public function chapter()
    {
        return $this->belongsTo(Chapter::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}
