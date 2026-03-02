<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UmrahPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'short_title',
        'long_title',
        'slug',
        'description',
        'short_description',
        'images',
        'makkah',
        'madinah',
        'key_points',
        'price',
        'discount',
        'is_featured',
        'airline_id',
        'from_date',
        'to_date',
        'user_id',
        'star'
    ];

    protected $casts = [
        'images' => 'array',
        'makkah' => 'array',
        'madinah' => 'array',
        'key_points' => 'array',
        'is_featured' => 'boolean',
        'from_date' => 'date',
        'to_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    // public function booking()
    // {
    //     return $this->hasMany(PackageBooking::class, 'package_id');
    // }
    public function airline()
    {
        return $this->belongsTo(Airline::class);
    }
}