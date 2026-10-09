<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Show extends Model
{
    protected $fillable = [
        'name',
        'description',
        'audio_file',
        'thumbnail',
        'duration',
    ];

    public function keyframes(): HasMany
    {
        return $this->hasMany(ShowKeyframe::class);
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(ShowSchedule::class);
    }
}
