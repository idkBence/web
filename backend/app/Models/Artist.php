<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artist extends Model
{
    protected $fillable = [
        'name',
        'speciality',
        'is_ready'
    ];

    function performances() {
        return $this->hasMany(Performance::class);
    }
}
