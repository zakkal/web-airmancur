<?php

namespace App\Console\Commands;

use App\Models\ShowSchedule;
use App\Services\ShowPlayerService;
use Illuminate\Console\Command;

class PlayScheduledShows extends Command
{
    protected $signature = 'shows:play-scheduled';

    protected $description = 'Play scheduled shows that are due';

    public function handle(ShowPlayerService $showPlayerService): int
    {
        $this->info('Checking for scheduled shows at: '.now()->format('Y-m-d H:i:s'));

        $pendingSchedules = ShowSchedule::where('status', 'pending')
            ->where('scheduled_at', '<=', now())
            ->with('show')
            ->get();

        $this->info("Found {$pendingSchedules->count()} pending schedules.");

        // Also show all pending schedules for debugging
        $allPending = ShowSchedule::where('status', 'pending')->with('show')->get();
        if ($allPending->isNotEmpty()) {
            $this->info('All pending schedules:');
            foreach ($allPending as $s) {
                $this->info("  - {$s->show->name} at {$s->scheduled_at->format('Y-m-d H:i:s')} (now: ".now()->format('Y-m-d H:i:s').')');
            }
        }

        if ($pendingSchedules->isEmpty()) {
            $this->info('No scheduled shows to play right now.');

            return Command::SUCCESS;
        }

        foreach ($pendingSchedules as $schedule) {
            $this->info("▶ Playing show: {$schedule->show->name}");

            $schedule->update(['status' => 'playing']);

            $success = $showPlayerService->playShow($schedule->show);

            if ($success) {
                $schedule->update(['status' => 'completed']);
                $this->info("✓ Show '{$schedule->show->name}' completed successfully.");
            } else {
                $schedule->update(['status' => 'cancelled']);
                $this->error("✗ Show '{$schedule->show->name}' failed to play. ESP32 might be offline.");
            }
        }

        return Command::SUCCESS;
    }
}
