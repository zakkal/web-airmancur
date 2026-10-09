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
}
