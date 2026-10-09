<?php

namespace App\Console\Commands;

use App\Models\ShowSchedule;
use Illuminate\Console\Command;

class CleanupOldSchedules extends Command
{
    protected $signature = 'schedules:cleanup';

    protected $description = 'Delete old completed/cancelled schedules older than 3 days';

    public function handle(): int
    {
        $this->info('🧹 Cleaning up old schedules...');

        $threeDaysAgo = now()->subDays(3);

        // Delete completed and cancelled schedules older than 3 days
        $deleted = ShowSchedule::whereIn('status', ['completed', 'cancelled'])
            ->where('scheduled_at', '<', $threeDaysAgo)
            ->delete();

        if ($deleted > 0) {
            $this->info("✅ Deleted {$deleted} old schedule(s) (older than 3 days)");
        } else {
            $this->info('ℹ️  No old schedules to delete');
        }

        return Command::SUCCESS;
    }
}
