<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'content',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
    protected function casts(): array
    {
        return [
            'content' => 'array',
        ];
    }

    // Optional: route key by slug
    public function getRouteKeyName()
    {
        return 'slug';
    }
}