<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'tags',
        'long_title',
        'images',
        'description',
        'excerpt',
        'faqs',
        'destinationable_id',
        'destinationable_type',
    ];

    protected $casts = [
        'images' => 'array',
        'faqs' => 'array',
    ];

    /**
     * Polymorphic relation to City or Country
     */
    public function destinationable()
    {
        return $this->morphTo();
    }

    public function getDestinationAirportCodeAttribute()
    {
        // Only proceed if destinationable exists
        if ($this->destinationable) {
            // If destinationable is City, get first airport
            if (method_exists($this->destinationable, 'airports')) {
                $firstAirport = $this->destinationable->airports()->first();
                return $firstAirport ? $firstAirport->code : null;
            }
        }

        return null;
    }
}