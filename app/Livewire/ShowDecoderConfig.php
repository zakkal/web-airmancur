<?php

namespace App\Livewire;

use App\Models\Show;
use App\Models\ShowSchedule;
use App\Models\ActivityLog;
use Carbon\Carbon;
use Livewire\Component;

class ShowDecoderConfig extends Component
{
    public $shows;

    public function mount()
    {
        $this->shows = collect();
        $this->loadShows();
    }

    public function loadShows()
    {
        // Load ONLY shows from effect-tester (decoder config)
        $this->shows = Show::select('id', 'name', 'description', 'audio_file', 'thumbnail', 'duration', 'loop_count', 'source', 'created_at')
            ->where('source', 'effect-tester')
            ->withCount(['schedules' => function ($query) {
                $query->where('status', 'pending');
            }])
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function deleteShow($showId)
    {
        $show = Show::find($showId);
        if ($show && $show->source === 'effect-tester') {
            $showName = $show->name;
            $show->delete();

            ActivityLog::create([
                'action' => 'Delete Show (Decoder Config)',
                'description' => "Deleted effect show: {$showName}",
                'ip_address' => request()->ip(),
            ]);

            $this->loadShows();
            $this->dispatch('success', message: "Show '{$showName}' deleted successfully!");
        } else {
            $this->dispatch('error', message: 'Show not found or invalid source');
        }
    }
    
    public function playShow($showId)
    {
        $show = Show::find($showId);
        if (!$show || $show->source !== 'effect-tester') {
            $this->dispatch('error', message: 'Show not found');
            return;
        }

        ActivityLog::create([
            'action' => 'Play Show (Decoder Config)',
            'description' => "Playing effect show: {$show->name} (Duration: {$show->duration}s, Loop: {$show->loop_count})",
            'ip_address' => request()->ip(),
        ]);

        $loopInfo = $show->loop_count == -1 ? '♾️ Forever' : ($show->loop_count > 0 ? "🔁 {$show->loop_count}x" : 'Once');
        $this->dispatch('success', message: "▶️ Playing: {$show->name} ({$loopInfo})");
        
        // Dispatch event to play show with duration and loop count
        $this->dispatch('play-effect-show', [
            'show_id' => $show->id,
            'show_name' => $show->name,
            'duration' => $show->duration,
            'loop_count' => $show->loop_count ?? 0,
        ]);
    }

    public function render()
    {
        return view('components.⚡show-decoder-config');
    }
}
