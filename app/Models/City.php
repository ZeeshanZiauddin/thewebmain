<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class City extends Model
{
    protected $fillable = [
        'name',
        'country_id',
    ];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function airports()
    {
        return $this->hasMany(Airport::class, 'city_id');
    }

    public function destinations()
    {
        return $this->morphMany(Destination::class, 'destinationable');
    }
}