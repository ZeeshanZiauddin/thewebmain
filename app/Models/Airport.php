<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Airport extends Model
{
    protected $fillable = ['name', 'code', 'city_id', 'country_id'];

    public function country()
    {
        return $this->belongsTo(Country::class, 'country_id');
    }
    public function city()
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public static function getCachedAirports()
    {
        return Cache::remember('airports_with_country', now()->addDay(), function () {
            return self::with('country')->get()->map(function ($airport) {
                return [
                    'id' => $airport->id,
                    'label' => $airport->name . ' (' . $airport->code . ')',
                ];
            })->toArray();
        });
    }
}