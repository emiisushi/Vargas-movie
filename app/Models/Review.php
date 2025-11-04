<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    // <-- ADD THIS ARRAY
    protected $fillable = [
        'movie_title',
        'star_rating',
        'review_content',
        'poster_url',
        'genre', // <-- ADD THIS
        'year',
    ];
}