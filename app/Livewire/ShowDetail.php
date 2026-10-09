<?php

namespace App\Livewire;

use App\Models\Show;
use App\Models\ShowKeyframe;
use App\Models\ShowSchedule;
use Livewire\Component;

class ShowDetail extends Component
{
    public $show;

    public $keyframes;

    public function mount($id)
    {
        $this->show = Show::with(['keyframes' => function ($query) {
            $query->orderBy('timestamp', 'asc');
        }, 'schedules'])->findOrFail($id);

        $this->keyframes = $this->show->keyframes;
    }

    public function deleteKeyframe($keyframeId)
    {
        $keyframe = ShowKeyframe::findOrFail($keyframeId);

        if ($keyframe->show_id !== $this->show->id) {
            session()->flash('error', 'Unauthorized action');

            return;
        }

        $keyframe->delete();

        // Refresh keyframes
        $this->keyframes = $this->show->keyframes()->orderBy('timestamp', 'asc')->get();

        $this->dispatch('success', message: 'Keyframe berhasil dihapus!');
    }

    public function updateKeyframe($keyframeId, $timestamp, $speed, $brightness)
    {
        $keyframe = ShowKeyframe::findOrFail($keyframeId);

        if ($keyframe->show_id !== $this->show->id) {
            session()->flash('error', 'Unauthorized action');

            return;
        }

        $data = $keyframe->data;
        $data['speed'] = (int) $speed;
        $data['brightness'] = (int) $brightness;

        $keyframe->update([
            'timestamp' => (int) $timestamp,
            'data' => $data,
        ]);

        // Refresh keyframes
        $this->keyframes = $this->show->keyframes()->orderBy('timestamp', 'asc')->get();

        $this->dispatch('success', message: 'Keyframe berhasil diupdate!');
    }

    public function addNewKeyframe($effectId, $effectName, $timestamp, $speed, $brightness)
    {
        $this->show->keyframes()->create([
            'timestamp' => (int) $timestamp,
            'type' => 'effect',
            'data' => [
                'effect_id' => (int) $effectId,
                'effect_name' => $effectName,
                'speed' => (int) $speed,
                'brightness' => (int) $brightness,
            ],
        ]);

        // Refresh keyframes
        $this->keyframes = $this->show->keyframes()->orderBy('timestamp', 'asc')->get();

        $this->dispatch('success', message: "Effect '{$effectName}' berhasil ditambahkan!");
    }

    public function cancelSchedule($scheduleId)
    {
        $schedule = ShowSchedule::findOrFail($scheduleId);

        if ($schedule->show_id !== $this->show->id) {
            session()->flash('error', 'Unauthorized action');

            return;
        }

        $schedule->update(['status' => 'cancelled']);

        // Refresh show with schedules
        $this->show = Show::with(['keyframes' => function ($query) {
            $query->orderBy('timestamp', 'asc');
        }, 'schedules'])->findOrFail($this->show->id);

        $this->dispatch('success', message: 'Jadwal berhasil dibatalkan!');
    }

    public function render()
    {
        return view('livewire.show-detail');
    }
}
