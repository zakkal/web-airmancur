<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PowerLog extends Model
{
    protected $fillable = [
        'voltage',
        'current',
        'power_watts',
    ];
}
