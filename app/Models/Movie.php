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
        'genre'
    ];
}
