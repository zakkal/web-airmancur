<?php

namespace App\Services;

use App\Jobs\PlayShowJob;
use App\Models\Show;
use App\Models\ShowSchedule;
use Illuminate\Support\Facades\Log;

class ShowPlayerService
{
    public function __construct(
        private Esp32Service $esp32Service
    ) {}

    /**
     * Play show on ESP32
     * Dispatch job to handle timing in background
     */
    public function playShow(Show $show): bool
    {
        try {
            // Check if ESP32 is reachable first
            if (! $this->esp32Service->isOnline()) {
                Log::warning("ESP32 offline, cannot play show {$show->id}");

                return false;
            }

            Log::info("Dispatching PlayShowJob for show {$show->id}");

            // Dispatch job synchronously (run immediately in foreground)
            // This ensures timing is accurate without needing queue worker
            PlayShowJob::dispatchSync($show);

            return true;
        } catch (\Exception $e) {
            Log::error('ShowPlayer error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Stop currently playing show
     */
    public function stopShow(): bool
    {
        try {
            $success = $this->esp32Service->stopShow();

            if ($success) {
                Log::info('Show stopped');
            }

            return $success;
        } catch (\Exception $e) {
            Log::error('StopShow error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Turn off all LED and pumps
     */
    public function turnOffAll(): bool
    {
        try {
            return $this->esp32Service->turnOffAll();
        } catch (\Exception $e) {
            Log::error('TurnOffAll error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Schedule a show to play at specific time
     */
    public function scheduleShow(Show $show, \DateTime $scheduledAt): ShowSchedule
    {
        return ShowSchedule::create([
            'show_id' => $show->id,
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
        ]);
    }

    /**
     * Check if ESP32 is online
     */
    public function isEsp32Online(): bool
    {
        return $this->esp32Service->isOnline();
    }
}
