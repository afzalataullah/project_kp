<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mission extends Model
{
    protected $guarded = [];

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'mission_users')
                    ->withPivot('status')
                    ->withTimestamps();
    }
}
