<?php

namespace App\Models;

use App\Enums\ReviewPlatform;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'customer_name',
        'agent_name',
        'destination',
        'message',
        'is_active',
        'platform'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'platform' => ReviewPlatform::class,
    ];
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

}