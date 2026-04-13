<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Logo extends Model
{
     protected $fillable = [
        'name',
        'description',
        'image',
        'is_active',
    ];
    
}
