<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SavedLightEffect extends Model
{
    protected $fillable = [
        'name',
        'effect_type',
        'rgb_r',
        'rgb_g',
        'rgb_b',
        'esp32_effect_id',
        'speed',
        'brightness',
        'description',
    ];

    protected $casts = [
        'rgb_r' => 'integer',
        'rgb_g' => 'integer',
        'rgb_b' => 'integer',
        'esp32_effect_id' => 'integer',
        'speed' => 'integer',
        'brightness' => 'integer',
    ];
}
