<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BrandDesign extends Model
{

public $timestamps = false;
     protected $fillable = [
        'title',
        'image',
        'description',
        'is_featured',
        'is_active',
    ];
}
