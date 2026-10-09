<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\Show;
use App\Models\ShowSchedule;
use App\Services\ShowPlayerService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Livewire\Component;

class ShowManager extends Component
{
    public $shows;

    public $currentlyPlaying = null;

    public $showScheduleModal = false;
    public $scheduleShowId;
    public $scheduleDate;
    public $scheduleTime;
    
    // Hidden properties for form submission
    public $scheduleShowIdHidden;
    public $scheduleDateHidden;
    public $scheduleTimeHidden;
    
    // Properties for view schedules modal
    public $allSchedules;
    public $pendingSchedules;
    public $completedSchedules;

    public function mount()
    {
        // Initialize collections
        $this->shows = collect();
        $this->allSchedules = collect();
        $this->pendingSchedules = collect();
        $this->completedSchedules = collect();
        
        // Load shows immediately on mount
        $this->loadShows();
    }
    
    public function loadSchedules()
    {
        // Don't cache collections directly - reload from DB (query cache will help)
        // Only show schedules from last 3 days (matching cleanup policy)
        $threeDaysAgo = now()->subDays(3);
        
        $this->allSchedules = \App\Models\ShowSchedule::with('show')
            ->where('scheduled_at', '>=', $threeDaysAgo)
            ->orderBy('scheduled_at', 'asc')
            ->get();
            
        $this->pendingSchedules = $this->allSchedules->where('status', 'pending');
        $this->completedSchedules = $this->allSchedules->whereIn('status', ['completed', 'playing', 'cancelled']);
    }
    
    public function openScheduleModal($showId)
    {
        logger()->info('openScheduleModal called', ['showId' => $showId]);
        
        $this->scheduleShowId = $showId;
        $this->showScheduleModal = true;
        $this->scheduleDate = date('Y-m-d');
        $this->scheduleTime = date('H:i');
        
        logger()->info('Modal state after open', [
            'showScheduleModal' => $this->showScheduleModal,
            'scheduleShowId' => $this->scheduleShowId
        ]);
    }
    
    public function closeScheduleModal()
    {
        $this->showScheduleModal = false;
        $this->reset(['scheduleShowId', 'scheduleDate', 'scheduleTime']);
    }

    public function loadShows()
    {
        // Aggressive optimization: Load minimal data only
        $this->shows = Show::select('id', 'name', 'description', 'audio_file', 'thumbnail', 'duration', 'created_at')
            ->withCount(['schedules' => function ($query) {
                $query->where('status', 'pending');
            }])
            ->orderBy('created_at', 'desc')
            ->limit(50) // Limit to 50 shows max
            ->get();
    }

    public function playShow($showId)
    {
        $show = Show::find($showId);
        if (! $show) {
            $this->dispatch('error', message: 'Show not found');

            return;
        }

        // Don't check ESP32 or send commands from Laravel
        // Let browser handle everything for perfect sync

        $this->currentlyPlaying = $showId;

        // Store in cache for audio auto-play detection
        Cache::put('last_played_show', [
            'show_id' => $show->id,
            'show_name' => $show->name,
            'audio_file' => $show->audio_file,
            'played_at' => now()->toIso8601String(),
        ], 30);

        ActivityLog::create([
            'action' => 'Play Show',
            'description' => "Started playing show: {$show->name}",
            'ip_address' => request()->ip(),
        ]);

        $this->dispatch('success', message: "Playing: {$show->name}");

        // Dispatch event to trigger BOTH audio + lights from browser
        $this->dispatch('play-show-audio', [
            'show_id' => $show->id,
            'audio_url' => $show->audio_file ? asset($show->audio_file) : null,
        ]);
    }

    public function stopShow()
    {
        if (! $this->currentlyPlaying) {
            return;
        }

        $showPlayerService = app(ShowPlayerService::class);
        $success = $showPlayerService->stopShow();

        if ($success) {
            $this->currentlyPlaying = null;

            ActivityLog::create([
                'action' => 'Stop Show',
                'description' => 'Stopped current show',
                'ip_address' => request()->ip(),
            ]);

            $this->dispatch('success', message: 'Show stopped');
        } else {
            $this->dispatch('error', message: 'Failed to stop show');
        }
    }

    public function scheduleShow($showId = null, $date = null, $time = null)
    {
        logger()->info('=== scheduleShow METHOD CALLED ===', [
            'showId_param' => $showId,
            'date_param' => $date,
            'time_param' => $time,
        ]);
        
        // Use passed parameters or fallback to properties
        $showId = $showId ?? $this->scheduleShowId;
        $date = $date ?? $this->scheduleDate;
        $time = $time ?? $this->scheduleTime;
        
        logger()->info('=== scheduleShow AFTER FALLBACK ===', [
            'showId' => $showId,
            'date' => $date,
            'time' => $time,
        ]);
        
        // Validate
        if (!$showId || !$date || !$time) {
            logger()->error('=== VALIDATION FAILED ===', [
                'showId' => $showId,
                'date' => $date,
                'time' => $time,
            ]);
            $this->dispatch('error', message: 'Missing required data');
            return;
        }

        $scheduledAt = Carbon::parse($date.' '.$time);
        
        logger()->info('=== PARSED DATETIME ===', [
            'scheduledAt' => $scheduledAt->toDateTimeString(),
            'isPast' => $scheduledAt->isPast(),
        ]);

        if ($scheduledAt->isPast()) {
            $this->dispatch('error', message: 'Cannot schedule in the past');
            return;
        }

        $show = Show::find($showId);
        
        if (!$show) {
            logger()->error('=== SHOW NOT FOUND ===', ['showId' => $showId]);
            $this->dispatch('error', message: 'Show not found');
            return;
        }
        
        logger()->info('=== CREATING SCHEDULE ===', [
            'show_id' => $showId,
            'scheduled_at' => $scheduledAt,
        ]);

        $schedule = ShowSchedule::create([
            'show_id' => $showId,
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
        ]);
        
        logger()->info('=== SCHEDULE CREATED ===', [
            'schedule_id' => $schedule->id,
            'schedule' => $schedule->toArray(),
        ]);

        ActivityLog::create([
            'action' => 'Schedule Show',
            'description' => "Scheduled show: {$show->name} for {$scheduledAt->format('Y-m-d H:i')}",
            'ip_address' => request()->ip(),
        ]);

        // Clear cache
        Cache::forget('shows_list');
        Cache::forget('schedules_all');

        // Reload shows to update counter
        $this->loadShows();
        
        logger()->info('=== SHOWS RELOADED ===', [
            'total_shows' => $this->shows->count(),
        ]);
        
        // Close modal
        $this->showScheduleModal = false;
        $this->reset(['scheduleShowId', 'scheduleDate', 'scheduleTime']);
        
        $this->dispatch('success', message: 'Show scheduled successfully!');
    }

    public function cancelSchedule($scheduleId)
    {
        try {
            logger()->info('=== CANCEL SCHEDULE CALLED ===', ['scheduleId' => $scheduleId]);
            
            $schedule = ShowSchedule::find($scheduleId);

            if (!$schedule) {
                $this->dispatch('error', message: 'Schedule not found');
                return;
            }

            // Check if schedule is currently playing
            if ($schedule->status === 'playing') {
                $this->dispatch('error', message: 'Tidak dapat membatalkan! Show sedang berjalan. Hentikan show terlebih dahulu.');
                return;
            }

            // Check if schedule is not pending
            if ($schedule->status !== 'pending') {
                $this->dispatch('error', message: 'Schedule ini sudah ' . $schedule->status . ' dan tidak dapat dibatalkan');
                return;
            }

            $show = $schedule->show;
            $schedule->update(['status' => 'cancelled']);
            
            logger()->info('=== SCHEDULE CANCELLED ===', ['schedule_id' => $schedule->id]);

            ActivityLog::create([
                'action' => 'Cancel Schedule',
                'description' => "Cancelled scheduled show: {$show->name} at {$schedule->scheduled_at->format('Y-m-d H:i')}",
                'ip_address' => request()->ip(),
            ]);

            // Clear cache
            Cache::forget('shows_list');
            Cache::forget('schedules_all');

            $this->loadShows();
            $this->loadSchedules();
            
            logger()->info('=== SHOWS AND SCHEDULES RELOADED ===');
            
            $this->dispatch('success', message: 'Schedule cancelled successfully!');
            
        } catch (\Exception $e) {
            logger()->error('=== CANCEL SCHEDULE ERROR ===', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $this->dispatch('error', message: 'Error cancelling schedule: ' . $e->getMessage());
        }
    }

    public function deleteShow($showId)
    {
        $show = Show::find($showId);
        if ($show) {
            $showName = $show->name;
            $show->delete();

            ActivityLog::create([
                'action' => 'Delete Show',
                'description' => "Deleted show: {$showName}",
                'ip_address' => request()->ip(),
            ]);

            // Clear cache
            Cache::forget('shows_list');
            Cache::forget('schedules_all');

            $this->loadShows();
            $this->dispatch('success', message: "Show '{$showName}' deleted successfully!");
        } else {
            $this->dispatch('error', message: 'Show not found');
        }
    }

    public function duplicateShow($showId)
    {
        $originalShow = Show::with('keyframes')->find($showId);
        if (! $originalShow) {
            $this->dispatch('error', message: 'Show not found');
            return;
        }

        $newShow = Show::create([
            'name' => $originalShow->name.' (Copy)',
            'description' => $originalShow->description,
            'audio_file' => $originalShow->audio_file,
            'thumbnail' => $originalShow->thumbnail,
            'duration' => $originalShow->duration,
        ]);

        foreach ($originalShow->keyframes as $keyframe) {
            $newShow->keyframes()->create([
                'timestamp' => $keyframe->timestamp,
                'type' => $keyframe->type,
                'data' => $keyframe->data,
            ]);
        }

        ActivityLog::create([
            'action' => 'Duplicate Show',
            'description' => "Duplicated show: {$originalShow->name}",
            'ip_address' => request()->ip(),
        ]);

        // Clear cache
        Cache::forget('shows_list');

        $this->loadShows();
        $this->dispatch('success', message: "Show '{$originalShow->name}' duplicated successfully!");
    }

    public function updateShow($showId, $name, $description)
    {
        $show = Show::find($showId);
        if (! $show) {
            $this->dispatch('error', message: 'Show not found');

            return;
        }

        $show->update([
            'name' => $name,
            'description' => $description,
        ]);

        ActivityLog::create([
            'action' => 'Update Show',
            'description' => "Updated show: {$show->name}",
            'ip_address' => request()->ip(),
        ]);

        // Clear cache
        Cache::forget('shows_list');

        $this->loadShows();
        $this->dispatch('success', message: 'Show updated successfully!');
    }

    public function render()
    {
        return view('livewire.show-manager');
    }
}
