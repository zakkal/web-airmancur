<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DmxLight extends Model
{
    protected $fillable = [
        'name',
        'dmx_start_address',
        'led_type',
        'channel_count',
        'position',
        'is_active',
        'saved_color',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get DMX end address based on LED type
     */
    public function getDmxEndAddressAttribute()
    {
        return $this->dmx_start_address + $this->channel_count - 1;
    }

    /**
     * Get DMX address range string
     */
    public function getDmxRangeAttribute()
    {
        return "DMX {$this->dmx_start_address}-{$this->dmx_end_address}";
    }

    /**
     * Scope untuk active lights
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk ordered by position
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('position');
    }
}
