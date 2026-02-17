<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name',
        'continent',
        'code',
    ];

    public function cities()
    {
        return $this->hasMany(City::class, 'country_id');
    }
    public function destinations()
    {
        return $this->morphMany(Destination::class, 'destinationable');
    }
}