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
        'source', // 'choreography' or 'effect-tester'
        'show_type', // 'audio' or 'timer'
        'loop_count', // 0 = no loop, 1-999 = loop N times, -1 = loop forever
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
