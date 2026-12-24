<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Show;
use App\Models\ShowSchedule;
use App\Services\ShowPlayerService;
use App\Models\ActivityLog;

new class extends Component
{
    public $shows;
    public $currentlyPlaying = null;

    public function mount()
    {
        $this->loadShows();
    }

    public function loadShows()
    {
        $this->shows = Show::with(['keyframes', 'schedules'])->orderBy('created_at', 'desc')->get();
    }

    public function playShow($showId)
    {
        $show = Show::find($showId);
        if (!$show) return;

        $this->currentlyPlaying = $showId;

        ActivityLog::create([
            'action' => 'Play Show',
            'description' => "Started playing show: {$show->name}",
            'ip_address' => request()->ip(),
        ]);

        $this->dispatch('show-playing', showId: $showId);
    }

    public function stopShow()
    {
        $showPlayerService = app(ShowPlayerService::class);
        $showPlayerService->stopShow();
        
        $this->currentlyPlaying = null;

        ActivityLog::create([
            'action' => 'Stop Show',
            'description' => 'Stopped current show',
            'ip_address' => request()->ip(),
        ]);
    }

    public function deleteShow($showId)
    {
        $show = Show::find($showId);
        if ($show) {
            $show->delete();
            
            ActivityLog::create([
                'action' => 'Delete Show',
                'description' => "Deleted show: {$show->name}",
                'ip_address' => request()->ip(),
            ]);

            $this->loadShows();
        }
    }

    public function duplicateShow($showId)
    {
        $originalShow = Show::with('keyframes')->find($showId);
        if (!$originalShow) return;

        $newShow = Show::create([
            'name' => $originalShow->name . ' (Copy)',
            'description' => $originalShow->description,
            'audio_file' => $originalShow->audio_file,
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

        $this->loadShows();
    }
};
?>

<div class="space-y-8">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <h2 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent mb-2">
                Show Manager
            </h2>
            <p class="text-gray-600">Manage and play your fountain choreography shows</p>
        </div>
        <div class="flex space-x-3">
            <button wire:click="$set('showTimerModal', true)" 
                    class="group relative px-6 py-4 bg-gradient-to-r from-purple-500 to-pink-500 hover:from-purple-600 hover:to-pink-600 text-white rounded-2xl font-semibold transition-all duration-300 shadow-lg hover:shadow-purple-500/50 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>⏱️ Timer Show</span>
            </button>
            <a href="/choreography-editor" 
               class="group relative px-6 py-4 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white rounded-2xl font-semibold transition-all duration-300 shadow-lg hover:shadow-blue-500/50 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                </svg>
                <span>🎵 Audio Show</span>
            </a>
        </div>
    </div>

    <!-- Currently Playing Banner -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentlyPlaying): ?>
    <div class="bg-white border-2 border-green-200 p-6 rounded-2xl shadow-lg">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-gradient-to-br from-green-500 to-emerald-500 rounded-xl flex items-center justify-center animate-bounce shadow-lg">
                    <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M8 5v14l11-7z"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-green-700 font-semibold text-lg">Show is currently playing...</p>
                    <p class="text-green-600 text-sm">The fountain is performing a choreography</p>
                </div>
            </div>
            <button wire:click="stopShow" class="px-6 py-3 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white rounded-xl font-semibold transition-all shadow-lg hover:shadow-red-500/50 flex items-center space-x-2">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6 6h12v12H6z"></path>
                </svg>
                <span>Stop Show</span>
            </button>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Shows Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $shows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $show): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div class="group bg-white rounded-2xl overflow-hidden border border-gray-200 hover:border-blue-300 transition-all duration-300 shadow-lg hover:shadow-xl hover:-translate-y-1">
            <!-- Card Header with Gradient -->
            <div class="h-32 bg-gradient-to-br from-blue-500 via-cyan-500 to-purple-500 relative overflow-hidden">
                <div class="absolute inset-0 bg-gradient-to-br from-blue-500/80 to-transparent"></div>
                <div class="absolute top-4 right-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentlyPlaying == $show->id): ?>
                    <span class="px-4 py-1.5 bg-green-500 text-white rounded-full text-xs font-bold shadow-lg animate-pulse flex items-center space-x-1">
                        <div class="w-2 h-2 bg-white rounded-full animate-ping"></div>
                        <span>Playing</span>
                    </span>
                    <?php else: ?>
                    <span class="px-4 py-1.5 bg-white/90 backdrop-blur-sm text-gray-700 rounded-full text-xs font-semibold shadow">
                        <?php echo e(gmdate('i:s', $show->duration)); ?>

                    </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <div class="absolute bottom-4 left-4">
                    <div class="w-16 h-16 bg-white rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-2 group-hover:text-blue-600 transition-colors">
                    <?php echo e($show->name); ?>

                </h3>
                <p class="text-gray-600 text-sm mb-6 line-clamp-2">
                    <?php echo e($show->description ?: 'No description provided'); ?>

                </p>

                <!-- Stats -->
                <div class="grid grid-cols-3 gap-4 mb-6">
                    <div class="text-center bg-gray-50 p-3 rounded-xl">
                        <p class="text-2xl font-bold text-blue-600"><?php echo e($show->keyframes->count()); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Keyframes</p>
                    </div>
                    <div class="text-center bg-gray-50 p-3 rounded-xl">
                        <p class="text-2xl font-bold text-cyan-600"><?php echo e($show->schedules->count()); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Schedules</p>
                    </div>
                    <div class="text-center bg-gray-50 p-3 rounded-xl">
                        <p class="text-xs font-bold text-purple-600"><?php echo e($show->created_at->diffForHumans()); ?></p>
                        <p class="text-xs text-gray-500 mt-1">Created</p>
                    </div>
                </div>

                <!-- Actions -->
                <div class="flex space-x-2">
                    <button wire:click="playShow(<?php echo e($show->id); ?>)" class="flex-1 px-4 py-3 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white rounded-xl transition-all font-semibold shadow-md hover:shadow-lg flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M8 5v14l11-7z"></path>
                        </svg>
                        <span>Play</span>
                    </button>
                    <button wire:click="duplicateShow(<?php echo e($show->id); ?>)" class="px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-700 hover:text-blue-600 rounded-xl transition-all border border-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                        </svg>
                    </button>
                    <button wire:click="deleteShow(<?php echo e($show->id); ?>)" wire:confirm="Are you sure you want to delete this show?" class="px-4 py-3 bg-red-50 hover:bg-red-100 text-red-600 hover:text-red-700 rounded-xl transition-all border border-red-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <div class="col-span-full">
            <div class="bg-white rounded-3xl p-16 text-center border border-gray-200 shadow-lg">
                <div class="w-24 h-24 bg-gradient-to-br from-blue-100 to-cyan-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-12 h-12 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-800 mb-2">No Shows Created Yet</h3>
                <p class="text-gray-600 mb-8">Start by creating your first choreography show</p>
                <a href="/choreography-editor" class="inline-flex items-center space-x-2 px-8 py-4 bg-gradient-to-r from-blue-500 to-cyan-500 hover:from-blue-600 hover:to-cyan-600 text-white rounded-2xl font-semibold transition-all shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Create Your First Show</span>
                </a>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\⚡show-manager.blade.php ENDPATH**/ ?>