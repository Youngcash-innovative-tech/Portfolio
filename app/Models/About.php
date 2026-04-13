<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
     protected $fillable = [
        'title',
        'description',
        'description_two',
        'tagline',
        'image',
        'skills',
        'is_active',
    ];

     protected $casts = [
        'skills' => 'array',
    ];
}
