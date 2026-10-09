<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ColorPreset extends Model
{
    protected $fillable = [
        'name',
        'red',
        'green',
        'blue',
    ];
}
