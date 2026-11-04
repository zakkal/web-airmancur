<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ShowKeyframe extends Model
{
    protected $fillable = [
        'show_id',
        'timestamp',
        'type',
        'data',
        'decoder_id',
        'channel_id',
    ];

    protected $casts = [
        'data' => 'array',
    ];

    public function show(): BelongsTo
    {
        return $this->belongsTo(Show::class);
    }
}
