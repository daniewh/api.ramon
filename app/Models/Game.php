<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'genre',
        'platform',
        'developer',
        'release_year',
        'description',
        'rating',
        'price',
    ];

    protected $casts = [
        'release_year' => 'integer',
        'rating'       => 'float',
        'price'        => 'float',
    ];
}