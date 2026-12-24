<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DecoderChannel extends Model
{
    protected $fillable = [
        'decoder_id',
        'channel_number',
        'name',
        'type',
        'description',
    ];

    protected $casts = [
        'channel_number' => 'integer',
    ];

    // Relationship: Channel belongs to Decoder
    public function decoder()
    {
        return $this->belongsTo(Decoder::class);
    }
}
