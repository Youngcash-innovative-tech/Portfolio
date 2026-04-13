<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventFlyer extends Model
{
       protected $fillable = [
        'title',
        'description',
        'event_date',
        'location',
        'image',
        'is_active',
    ];
}
