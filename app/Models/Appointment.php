<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'full_name', 'email', 'phone', 'brand_name',
        'appointment_date', 'appointment_time', 'meeting_type',
        'services', 'project_description', 'project_deadline',
        'budget', 'referral', 'additional_notes',
    ];

    protected $casts = [
        'services' => 'array',
    ];
}