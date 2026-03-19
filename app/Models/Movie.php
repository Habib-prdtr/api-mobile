<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Movie extends Model
{
    protected $fillable = [
        'title',
        'overview',
        'poster_url',
        'backdrop_url',
        'release_date',
        'rating',
        'genre',
        'video_url'
    ];

    protected $hidden = [
        'created_at',
        'updated_at',
    ];
}
