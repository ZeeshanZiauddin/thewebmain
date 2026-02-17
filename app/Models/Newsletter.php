<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Newsletter extends Model
{
    protected $fillable = [
        'email',
        'fields',
    ];

    // Cast fields JSON column to array automatically
    protected $casts = [
        'fields' => 'array',
    ];
}