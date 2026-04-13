<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
     protected $fillable = [
        'brand_name',
        'description',
        'email',
        'phone',
        'year',
        'address',
        'copyright_text',
        'is_active',
    ];
}
