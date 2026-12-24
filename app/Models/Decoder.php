<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Decoder extends Model
{
    protected $fillable = [
        'name',
        'description',
        'dmx_start_address',
    ];

    protected $casts = [
        'dmx_start_address' => 'integer',
    ];

    // Relationship: Decoder has many channels
    public function channels()
    {
        return $this->hasMany(DecoderChannel::class)->orderBy('channel_number');
    }
}
