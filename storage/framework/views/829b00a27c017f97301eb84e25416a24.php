<?php

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Show;
use App\Models\ShowKeyframe;
use App\Services\AudioProcessorService;
use App\Models\ActivityLog;

new class extends Component
{
    use WithFileUploads;

    public $name = '';
    public $description = '';
    public $audioFile;
    public $duration = 0;
    public $keyframes = [];
    public $currentTime = 0;

    public $selectedType = 'led';
    public $ledRed = 255;
    public $ledGreen = 0;
    public $ledBlue = 0;
    public $pumpId = 1;
    public $pumpSpeed = 50;

    public function addKeyframe()
    {
        $data = [];
        
        if ($this->selectedType === 'led') {
            $data = [
                'red' => $this->ledRed,
                'green' => $this->ledGreen,
                'blue' => $this->ledBlue,
            ];
        } else {
            $data = [
                'pump_id' => $this->pumpId,
                'speed' => $this->pumpSpeed,
            ];
        }

        $this->keyframes[] = [
            'timestamp' => $this->currentTime,
            'type' => $this->selectedType,
            'data' => $data,
        ];

        usort($this->keyframes, fn($a, $b) => $a['timestamp'] <=> $b['timestamp']);
    }

    public function removeKeyframe($index)
    {
        unset($this->keyframes[$index]);
        $this->keyframes = array_values($this->keyframes);
    }

    public function saveShow()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'duration' => 'required|integer|min:0',
        ]);

        $audioPath = null;
        if ($this->audioFile) {
            $audioPath = $this->audioFile->store('audio', 'public');
        }

        $show = Show::create([
            'name' => $this->name,
            'description' => $this->description,
            'audio_file' => $audioPath,
            'duration' => $this->duration,
        ]);

        foreach ($this->keyframes as $keyframe) {
            $show->keyframes()->create($keyframe);
        }

        ActivityLog::create([
            'action' => 'Create Show',
            'description' => "Created new show: {$this->name}",
            'ip_address' => request()->ip(),
        ]);

        session()->flash('message', 'Show created successfully!');
        return redirect('/show-manager');
    }

    public function processAudio()
    {
        if (!$this->audioFile) return;

        $audioProcessor = app(AudioProcessorService::class);
        $result = $audioProcessor->processAudio($this->audioFile->getRealPath());
        
        $this->duration = $result['duration'];
    }
};
?>

<div class="space-y-6">
    <h2 class="text-3xl font-bold text-gray-800">Choreography Editor</h2>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">Show Details</h3>
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Show Name</label>
                <input type="text" wire:model="name" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea wire:model="description" rows="3" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Audio File (MP3, WAV, OGG - Max 10MB)</label>
                <input type="file" wire:model="audioFile" accept="audio/*" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($audioFile): ?>
                <button wire:click="processAudio" class="mt-2 px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">
                    Process Audio
                </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Duration (seconds)</label>
                <input type="number" wire:model="duration" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent">
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">Timeline Editor</h3>
        
        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-2">Current Time (ms)</label>
            <input type="number" wire:model="currentTime" step="100" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Keyframe Type</label>
                <select wire:model="selectedType" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="led">LED Color</option>
                    <option value="pump">Pump Control</option>
                </select>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedType === 'led'): ?>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Red: <?php echo e($ledRed); ?></label>
                    <input type="range" wire:model.live="ledRed" min="0" max="255" class="w-full">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Green: <?php echo e($ledGreen); ?></label>
                    <input type="range" wire:model.live="ledGreen" min="0" max="255" class="w-full">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Blue: <?php echo e($ledBlue); ?></label>
                    <input type="range" wire:model.live="ledBlue" min="0" max="255" class="w-full">
                </div>
                <div class="h-20 rounded-lg" style="background-color: rgb(<?php echo e($ledRed); ?>, <?php echo e($ledGreen); ?>, <?php echo e($ledBlue); ?>);"></div>
            </div>
            <?php else: ?>
            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pump ID</label>
                    <select wire:model="pumpId" class="w-full px-4 py-2 border border-gray-300 rounded-lg">
                        <option value="1">Pump 1</option>
                        <option value="2">Pump 2</option>
                        <option value="3">Pump 3</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Speed: <?php echo e($pumpSpeed); ?>%</label>
                    <input type="range" wire:model.live="pumpSpeed" min="0" max="100" class="w-full">
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <button wire:click="addKeyframe" class="w-full px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
            + Add Keyframe at <?php echo e($currentTime); ?>ms
        </button>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">Keyframes (<?php echo e(count($keyframes)); ?>)</h3>
        
        <div class="space-y-2 max-h-96 overflow-y-auto">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $keyframes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $keyframe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                <div class="flex items-center space-x-4">
                    <span class="font-bold text-purple-600"><?php echo e($keyframe['timestamp']); ?>ms</span>
                    <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-semibold">
                        <?php echo e(strtoupper($keyframe['type'])); ?>

                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keyframe['type'] === 'led'): ?>
                    <div class="w-8 h-8 rounded" style="background-color: rgb(<?php echo e($keyframe['data']['red']); ?>, <?php echo e($keyframe['data']['green']); ?>, <?php echo e($keyframe['data']['blue']); ?>);"></div>
                    <span class="text-sm text-gray-600">RGB(<?php echo e($keyframe['data']['red']); ?>, <?php echo e($keyframe['data']['green']); ?>, <?php echo e($keyframe['data']['blue']); ?>)</span>
                    <?php else: ?>
                    <span class="text-sm text-gray-600">Pump <?php echo e($keyframe['data']['pump_id']); ?> - <?php echo e($keyframe['data']['speed']); ?>%</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <button wire:click="removeKeyframe(<?php echo e($index); ?>)" class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded transition">
                    Remove
                </button>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <p class="text-center text-gray-400 py-8">No keyframes added yet</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="flex justify-end space-x-4">
        <a href="/show-manager" class="px-6 py-3 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-semibold transition">
            Cancel
        </a>
        <button wire:click="saveShow" class="px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-semibold transition">
            Save Show
        </button>
    </div>
</div>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\⚡choreography-editor.blade.php ENDPATH**/ ?>