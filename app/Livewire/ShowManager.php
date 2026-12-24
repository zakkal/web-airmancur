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
    
    // Timer Show Modal Properties
    public $showTimerModal = false;
    public $timerShowName = '';
    public $timerShowDuration = 60; // Default 1 minute
    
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
    
    public function createTimerShow()
    {
        $this->validate([
            'timerShowName' => 'required|min:3',
            'timerShowDuration' => 'required|integer|min:10|max:600', // 10s to 10 minutes
        ]);
        
        $show = Show::create([
            'name' => $this->timerShowName,
            'duration' => $this->timerShowDuration,
            'show_type' => 'timer',
            'source' => 'timer',
            'audio_file' => null,
        ]);
        
        ActivityLog::create([
            'action' => 'Create Timer Show',
            'description' => "Created timer show: {$this->timerShowName} ({$this->timerShowDuration} seconds)",
            'ip_address' => request()->ip(),
        ]);
        
        $this->showTimerModal = false;
        $this->reset(['timerShowName', 'timerShowDuration']);
        
        return redirect()->route('timer-editor');
    }

    public function loadShows()
    {
        // Aggressive optimization: Load minimal data only
        // ONLY show choreography shows (with audio), exclude effect-tester shows
        $this->shows = Show::select('id', 'name', 'description', 'audio_file', 'thumbnail', 'duration', 'source', 'created_at')
            ->where('source', 'choreography') // Filter: only choreography shows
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
        // Use passed parameters or fallback to properties
        $showId = $showId ?? $this->scheduleShowId;
        $date = $date ?? $this->scheduleDate;
        $time = $time ?? $this->scheduleTime;
        
        // Validate
        if (!$showId || !$date || !$time) {
            $this->dispatch('error', message: 'Missing required data');
            return;
        }

        $scheduledAt = Carbon::parse($date.' '.$time);

        if ($scheduledAt->isPast()) {
            $this->dispatch('error', message: 'Cannot schedule in the past');
            return;
        }

        $show = Show::find($showId);
        
        if (!$show) {
            $this->dispatch('error', message: 'Show not found');
            return;
        }

        $schedule = ShowSchedule::create([
            'show_id' => $showId,
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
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
        $schedule = ShowSchedule::create([
            'show_id' => $showId,
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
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
        
        // Close modal
        $this->showScheduleModal = false;
        $this->reset(['scheduleShowId', 'scheduleDate', 'scheduleTime']);
        
        $this->dispatch('success', message: 'Show scheduled successfully!');
    }

    public function cancelSchedule($scheduleId)
    {
        try {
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
            
            $this->dispatch('success', message: 'Schedule cancelled successfully!');
            
        } catch (\Exception $e) {
            \Log::error('Cancel schedule error: ' . $e->getMessage());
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
            'source' => $originalShow->source, // Copy source type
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

    /**
     * Check for pending schedules that should be played now
     * Called by JavaScript every 10 seconds
     * FIXED: Wide backend window (±60s) but precise JavaScript trigger (±2s)
     */
    public function checkPendingSchedules()
    {
        $now = now();
        
        // WIDE WINDOW: Get schedules within ±60 seconds
        // JavaScript will handle precise ±2 second triggering
        $dueSchedules = ShowSchedule::where('status', 'pending')
            ->where('scheduled_at', '<=', $now->copy()->addSeconds(60))
            ->where('scheduled_at', '>=', $now->copy()->subSeconds(60))
            ->with(['show', 'show.keyframes'])
            ->get();
        
        if ($dueSchedules->isEmpty()) {
            return [];
        }
        
        \Log::info('[Auto-Play] Found schedules', [
            'count' => $dueSchedules->count(),
            'now' => $now->toDateTimeString(),
            'schedules' => $dueSchedules->pluck('id', 'scheduled_at')->toArray()
        ]);
        
        // Return schedule data for browser to play
        return $dueSchedules->map(function($schedule) use ($now) {
            // Build proper audio URL using Laravel Storage
            $audioUrl = null;
            if ($schedule->show->audio_file) {
                // Use Storage::url() for files in storage/app/public
                $audioUrl = \Storage::url($schedule->show->audio_file);
            }
            
            return [
                'id' => $schedule->id,
                'show_id' => $schedule->show->id,
                'show_name' => $schedule->show->name,
                'audio_file' => $audioUrl,
                'duration' => $schedule->show->duration, // Duration in seconds
                'loop_count' => $schedule->show->loop_count ?? 0, // NEW: Loop count
                'scheduled_at' => $schedule->scheduled_at->toIso8601String(),
                'seconds_until_play' => $schedule->scheduled_at->diffInSeconds($now, false),
                'keyframes' => $schedule->show->keyframes()->orderBy('timestamp')->get()
            ];
        })->toArray();
    }

    public function render()
    {
        return view('livewire.show-manager');
    }
}
