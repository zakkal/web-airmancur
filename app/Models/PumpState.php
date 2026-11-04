<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PumpState extends Model
{
    protected $fillable = [
        'pump_number',
        'speed',
        'is_on',
    ];

    protected $casts = [
        'is_on' => 'boolean',
    ];

    // Disable created_at timestamp (only use updated_at)
    const CREATED_AT = null;
}
