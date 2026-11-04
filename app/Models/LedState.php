<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LedState extends Model
{
    protected $fillable = [
        'red',
        'green',
        'blue',
        'brightness',
        'is_on',
    ];

    protected $casts = [
        'is_on' => 'boolean',
    ];

    // Disable created_at timestamp (only use updated_at)
    const CREATED_AT = null;
}
