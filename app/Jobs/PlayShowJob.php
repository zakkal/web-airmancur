<?php

namespace App\Jobs;

use App\Models\Show;
use App\Services\Esp32Service;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class PlayShowJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public Show $show
    ) {}

    /**
     * Execute the job.
     */
    public function handle(Esp32Service $esp32Service): void
    {
        try {
            Log::info("PlayShowJob started for show {$this->show->id}");

            // Check if ESP32 is reachable first
            if (! $esp32Service->isOnline()) {
                Log::warning("ESP32 offline, cannot play show {$this->show->id}");

                return;
            }

            // Get all keyframes ordered by timestamp
            $keyframes = $this->show->keyframes()->orderBy('timestamp')->get();

            Log::info("Playing show {$this->show->id} with ".count($keyframes).' keyframes');

            // Turn on all channels first
            $esp32Service->turnOnAll();

            // Play keyframes dengan timing dari Laravel
            foreach ($keyframes as $index => $keyframe) {
                $timestamp = $keyframe->timestamp;

                // Sleep sampai waktu keyframe (dari start of show)
                if ($index === 0 && $timestamp > 0) {
                    usleep($timestamp * 1000); // Convert ms to microseconds
                } elseif ($index > 0) {
                    $previousTimestamp = $keyframes[$index - 1]->timestamp;
                    $delay = $timestamp - $previousTimestamp;
                    if ($delay > 0) {
                        usleep($delay * 1000); // Convert ms to microseconds
                    }
                }

                // Execute keyframe based on type
                if ($keyframe->type === 'effect') {
                    $effectId = $keyframe->data['effect_id'] ?? 1;
                    $speed = $keyframe->data['speed'] ?? 50;
                    $brightness = $keyframe->data['brightness'] ?? 100;
                    $decoder = $keyframe->decoder_id ?? 1;  // NEW: Get decoder from keyframe
                    $channel = $keyframe->channel_id ?? 1;  // NEW: Get channel from keyframe
                    
                    // NEW: Check if custom RGB effect
                    $customRgb = null;
                    if (isset($keyframe->data['rgb_r'])) {
                        $customRgb = [
                            'r' => $keyframe->data['rgb_r'],
                            'g' => $keyframe->data['rgb_g'],
                            'b' => $keyframe->data['rgb_b'],
                        ];
                    }

                    Log::info("Playing effect {$effectId} at {$timestamp}ms (Decoder: {$decoder}, Channel: {$channel}, Speed: {$speed}%, Brightness: {$brightness}%)");

                    // Set speed and brightness first
                    $esp32Service->setEffectSpeed($speed);
                    $esp32Service->setMasterBrightness($brightness);

                    // Start effect with decoder and channel
                    $esp32Service->startEffect($effectId, $decoder, $channel, $customRgb);

                } elseif ($keyframe->type === 'led') {
                    $red = $keyframe->data['red'] ?? 0;
                    $green = $keyframe->data['green'] ?? 0;
                    $blue = $keyframe->data['blue'] ?? 0;
                    $decoder = $keyframe->decoder_id ?? 1;  // NEW: Get decoder from keyframe
                    $channel = $keyframe->channel_id ?? 1;  // NEW: Get channel from keyframe

                    Log::info("Setting LED color RGB({$red}, {$green}, {$blue}) at {$timestamp}ms (Decoder: {$decoder}, Channel: {$channel})");

                    // Stop any running effect first
                    $esp32Service->stopEffect();

                    // Set LED color on specified decoder and channel
                    $esp32Service->setColor($red, $green, $blue, $decoder, $channel);

                } elseif ($keyframe->type === 'effect_off') {
                    // NEW: Turn off specific channel after effect duration
                    $decoder = $keyframe->decoder_id ?? 1;
                    $channel = $keyframe->channel_id ?? 1;

                    Log::info("Turning OFF channel at {$timestamp}ms (Decoder: {$decoder}, Channel: {$channel})");

                    // Turn off by setting color to black (0,0,0)
                    $esp32Service->setColor(0, 0, 0, $decoder, $channel);

                } elseif ($keyframe->type === 'pump') {
                    $pumpId = $keyframe->data['pump_id'] ?? 1;
                    $speed = $keyframe->data['speed'] ?? 0;
                    $decoder = $keyframe->decoder_id ?? 1;  // NEW: Get decoder from keyframe
                    $channel = $keyframe->channel_id ?? 1;  // NEW: Get channel from keyframe

                    Log::info("Setting pump at {$timestamp}ms (Decoder: {$decoder}, Channel: {$channel}, Speed: {$speed}%)");

                    $esp32Service->controlPump($pumpId, $speed, $decoder, $channel);
                }
            }

            Log::info("Show {$this->show->id} ({$this->show->name}) playback completed");
        } catch (\Exception $e) {
            Log::error('PlayShowJob error: '.$e->getMessage());
        }
    }
}
