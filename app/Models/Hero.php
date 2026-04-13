<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hero extends Model
{
    // protected $table = [
    //     'heroes'
    // ];


    protected $fillable = [
        'welcome_text',
        'title',
        'subtitle',
        'image',
        'is_active',
    ];
}
