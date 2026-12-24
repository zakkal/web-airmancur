<!-- Single root element wrapper for Livewire -->
<div x-data="{}" x-on:play-effect-show.window="
    console.log('[Alpine Event] Received:', $event.detail);
    const showData = Array.isArray($event.detail) ? $event.detail[0] : $event.detail;
    const showId = showData.show_id;
    const showName = showData.show_name || 'Effect Show';
    const duration = parseInt(showData.duration) || 60;
    const loopCount = parseInt(showData.loop_count) || 0;
    
    console.log('[Effect Show] Playing via Alpine:', showName, 'Duration:', duration, 'Loop:', loopCount);
    
    fetch('/api/show/' + showId + '/keyframes')
        .then(r => r.json())
        .then(data => {
            console.log('[Effect Show] Loaded keyframes:', data.keyframes);
            playEffectShowWithLoop(data.keyframes, showName, duration, loopCount);
        })
        .catch(err => console.error('[Effect Show] Error:', err));
">

    <div class="space-y-5">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-md">
            <div class="px-6 py-5 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-slate-800">Show Decoder Config</h2>
                        <p class="text-sm text-slate-500">Effect shows without audio</p>
                    </div>
                </div>
                <div class="flex space-x-2">
                    <a href="/effect-tester" wire:navigate 
                       class="px-5 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 text-white font-bold text-sm rounded-lg transition shadow-md flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                        </svg>
                        <span>🎵 With Audio</span>
                    </a>
                    <a href="/show-decoder-no-audio" wire:navigate 
                       class="px-5 py-2.5 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white font-bold text-sm rounded-lg transition shadow-md flex items-center space-x-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>⏱️ No Audio</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Empty State -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($shows->isEmpty()): ?>
            <div class="bg-white rounded-xl border-2 border-dashed border-slate-300 p-12 text-center shadow-sm">
                <div class="w-20 h-20 bg-gradient-to-br from-cyan-100 to-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-slate-800 mb-2">No Effect Shows Yet</h3>
                <p class="text-slate-600 mb-6">Create a show with or without audio</p>
                <div class="flex justify-center space-x-3">
                    <a href="/effect-tester" wire:navigate 
                       class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 text-white rounded-lg font-semibold transition shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                        </svg>
                        <span>🎵 With Audio</span>
                    </a>
                    <a href="/show-decoder-no-audio" wire:navigate 
                       class="inline-flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 text-white rounded-lg font-semibold transition shadow-md">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>⏱️ No Audio</span>
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Shows Grid (with Effect 10 Tester as first card) -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                <!-- 🆕 EFFECT 10: PUMP CHASE TESTER CARD -->
                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                    <!-- Header dengan gradient green/emerald -->
                    <div class="bg-gradient-to-r from-green-500 to-emerald-600 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="flex-1 text-sm font-bold text-white truncate mr-2">
                                🆕 Effect 10: Pump Chase
                            </h3>
                            <span class="px-2 py-1 bg-white/30 backdrop-blur-sm text-white rounded-md text-xs font-bold">
                                Native
                            </span>
                        </div>
                        
                        <p class="text-green-50 text-xs truncate mb-2">
                            Test sequential pump activation (Ch1→30)
                        </p>
                        
                        <div class="space-y-2">
                            <!-- Speed -->
                            <div class="flex items-center justify-between">
                                <span class="text-green-100 text-xs font-medium">Speed</span>
                                <span class="px-2 py-1 bg-white/20 backdrop-blur-sm text-white rounded text-xs font-bold" id="pumpChaseSpeedDisplay">
                                    100%
                                </span>
                            </div>
                            <input type="range" min="1" max="100" value="100" 
                                   id="pumpChaseSpeedSlider"
                                   oninput="document.getElementById('pumpChaseSpeedDisplay').textContent = this.value + '%'"
                                   class="w-full h-1.5 bg-white/20 rounded-lg appearance-none cursor-pointer accent-white">
                            
                            <!-- Decoder -->
                            <div class="flex items-center justify-between mt-2 pt-2 border-t border-white/20">
                                <span class="text-green-100 text-xs font-medium">Decoder</span>
                            </div>
                            <select id="pumpChaseDecoder" 
                                    class="w-full px-2 py-1.5 bg-white/90 text-slate-800 rounded text-xs font-semibold cursor-pointer">
                                <option value="1">D1 (Ch 1-30)</option>
                                <option value="2">D2 (Ch 31-60)</option>
                                <option value="3">D3 (Ch 61-90)</option>
                                <option value="4">D4 (Ch 91-120)</option>
                                <option value="5">D5 (Ch 121-150)</option>
                                <option value="6">D6 (Ch 151-180)</option>
                                <option value="7">D7 (Ch 181-210)</option>
                            </select>
                        </div>
                    </div>

                    <!-- Stats Section -->
                    <div class="p-3 bg-gradient-to-br from-green-50 to-emerald-50">
                        <div class="text-center">
                            <div class="text-xs text-slate-600 font-medium">
                                ⚡ VERY FAST (~0.3s/cycle at speed 100)
                            </div>
                            <div class="text-xs text-orange-600 font-bold mt-1">
                                ⚠️ Upload firmware first!
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="p-3 space-y-2">
                        <button type="button"
                                onclick="testPumpChaseEffect()"
                                class="w-full px-4 py-2.5 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-lg transition font-semibold text-sm flex items-center justify-center space-x-2 cursor-pointer shadow-lg">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"></path>
                            </svg>
                            <span>▶️ START</span>
                        </button>
                        
                        <button type="button"
                                onclick="stopPumpChaseEffect()"
                                class="w-full px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg transition text-sm font-semibold border border-red-200 cursor-pointer">
                            <svg class="w-4 h-4 inline mr-1" fill="currentColor" viewBox="0 0 24 24">
                                <rect x="6" y="6" width="12" height="12"></rect>
                            </svg>
                            ⏹️ STOP
                        </button>
                    </div>
                </div>

                <!-- Show Cards Loop -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $shows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $show): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="bg-white rounded-xl shadow-md hover:shadow-xl transition-all duration-300 overflow-hidden">
                    <!-- Header dengan gradient cyan/blue -->
                    <div class="bg-gradient-to-r from-cyan-500 to-blue-600 p-4">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="flex-1 text-sm font-bold text-white truncate mr-2">
                                <?php echo e($show->name); ?>

                            </h3>
                            <span class="px-2 py-1 bg-white/30 backdrop-blur-sm text-white rounded-md text-xs font-bold">
                                Effect
                            </span>
                        </div>
                        
                        <p class="text-cyan-50 text-xs truncate mb-2">
                            <?php echo e($show->description ?: 'No description'); ?>

                        </p>
                        
                        <div class="flex items-center justify-between">
                            <span class="text-cyan-100 text-xs font-medium">Duration</span>
                            <span class="px-2 py-1 bg-white/20 backdrop-blur-sm text-white rounded text-xs font-bold">
                                <?php echo e(gmdate('i:s', $show->duration)); ?>

                            </span>
                        </div>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($show->loop_count && $show->loop_count != 0): ?>
                        <div class="flex items-center justify-between mt-2 pt-2 border-t border-white/20">
                            <span class="text-cyan-100 text-xs font-medium">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($show->loop_count == -1): ?>
                                    ♾️ Loop Forever
                                <?php else: ?>
                                    🔁 Loop <?php echo e($show->loop_count); ?>x
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                            <span class="px-2 py-1 bg-purple-500/80 backdrop-blur-sm text-white rounded text-xs font-bold">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($show->loop_count == -1): ?>
                                    Unlimited
                                <?php else: ?>
                                    <?php echo e(gmdate('i:s', $show->duration * ($show->loop_count + 1))); ?> total
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Stats Section -->
                    <div class="p-3 bg-gradient-to-br from-cyan-50 to-blue-50">
                        <div class="grid grid-cols-3 gap-3">
                            <div class="text-center">
                                <div class="text-xl font-bold text-cyan-600 mb-0.5"><?php echo e($show->keyframes->count()); ?></div>
                                <div class="text-xs text-slate-600 font-medium">Effects</div>
                            </div>
                            <div class="text-center">
                                <div class="text-xl font-bold text-blue-600 mb-0.5"><?php echo e($show->schedules->where('status', 'pending')->count()); ?></div>
                                <div class="text-xs text-slate-600 font-medium">Scheduled</div>
                            </div>
                            <div class="text-center">
                                <div class="text-sm font-bold text-slate-700 mb-0.5"><?php echo e($show->created_at->format('M d')); ?></div>
                                <div class="text-xs text-slate-500 font-medium">Created</div>
                            </div>
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="p-3 space-y-2">
                        <!-- View Detail Button -->
                        <a href="/show-decoder/<?php echo e($show->id); ?>" wire:navigate
                           class="w-full px-4 py-2.5 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg transition font-semibold text-sm flex items-center justify-center space-x-2 cursor-pointer shadow-lg">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            <span>View Detail & Edit</span>
                        </a>
                        
                        <!-- Play Now Button -->
                        <button type="button"
                                wire:click="playShow(<?php echo e($show->id); ?>)"
                                class="w-full px-4 py-2.5 bg-gradient-to-r from-green-600 to-emerald-600 hover:from-green-700 hover:to-emerald-700 text-white rounded-lg transition font-semibold text-sm flex items-center justify-center space-x-2 cursor-pointer shadow-lg">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M8 5v14l11-7z"></path>
                            </svg>
                            <span>▶️ Play Now</span>
                        </button>
                        
                        <!-- Delete Button -->
                        <button type="button"
                                onclick="
                                    if(confirm('Are you sure you want to delete this effect show?')) { 
                                        this.closest('.bg-white').style.opacity = '0.5';
                                        this.closest('.bg-white').style.pointerEvents = 'none';
                                        window.Livewire.find('<?php echo e($_instance->getId()); ?>').deleteShow(<?php echo e($show->id); ?>);
                                    }
                                "
                                class="w-full px-4 py-2 bg-red-50 hover:bg-red-100 text-red-700 rounded-lg transition text-sm font-semibold border border-red-200 cursor-pointer">
                            <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                            Delete Show
                        </button>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <script>
    function testPumpChaseEffect() {
        const speed = parseInt(document.getElementById('pumpChaseSpeedSlider').value);
        const decoder = parseInt(document.getElementById('pumpChaseDecoder').value);
        
        console.log(`[Pump Chase] Testing Effect 10: Speed=${speed}, Decoder=${decoder}`);
        console.log('[Pump Chase] Sending POST to /api/mqtt/effect/play');
        
        fetch('/api/mqtt/effect/play', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({
                decoder: decoder,
                channel: 1,
                effect: 10,
                speed: speed,
                brightness: 100
            })
        })
        .then(response => {
            console.log('[Pump Chase] Response status:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('[Pump Chase] Success:', data);
            alert(`✅ Pump Chase started!\nDecoder: ${decoder}\nSpeed: ${speed}%`);
        })
        .catch(err => {
            console.error('[Pump Chase] Error:', err);
            alert(`❌ Failed to start effect.\nError: ${err.message}\nCheck browser console (F12) for details.`);
        });
    }

    function stopPumpChaseEffect() {
        const decoder = parseInt(document.getElementById('pumpChaseDecoder').value);
        
        console.log(`[Pump Chase] Stopping Decoder ${decoder}`);
        
        fetch('/api/mqtt/effect/stop', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
            },
            body: JSON.stringify({
                decoder: decoder,
                channel: 1
            })
        })
        .then(response => {
            console.log('[Pump Chase] Stop response:', response.status);
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
        })
        .then(data => {
            console.log('[Pump Chase] Stopped:', data);
            alert(`⏹️ Effect stopped on Decoder ${decoder}`);
        })
        .catch(err => {
            console.error('[Pump Chase] Stop error:', err);
            alert(`❌ Failed to stop effect.\nError: ${err.message}`);
        });
    }
    </script>

    <!-- Mini Popup - Now Playing (Full Duration) -->
    <div id="showCountdownPopup" 
         style="display: none; position: fixed; top: 80px; right: 24px; z-index: 9999;"
         class="bg-gradient-to-r from-green-600 to-emerald-600 text-white px-6 py-4 rounded-xl shadow-2xl border-2 border-white/20 backdrop-blur-sm animate-slide-in">
        <div class="flex items-center space-x-4">
            <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center">
                <svg class="w-6 h-6 text-white animate-pulse" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M8 5v14l11-7z"></path>
                </svg>
            </div>
            <div>
                <div class="text-xs font-semibold text-white/80 uppercase tracking-wide">▶️ Now Playing</div>
                <div class="text-lg font-bold" id="showNameDisplay">Show Name</div>
                <div class="text-sm font-medium text-white/90 mt-1">
                    <span id="loopInfoDisplay" class="text-green-200"></span>
                </div>
                <div class="text-sm font-medium text-white/90 mt-0.5">
                    ⏱️ <span id="countdownDisplay">00:00</span> 
                    <span class="text-white/60">/ </span>
                    <span id="totalDurationDisplay">00:00</span>
                </div>
            </div>
            <button onclick="stopShowPlayback()" 
                    class="ml-4 w-8 h-8 bg-red-500/80 hover:bg-red-600 rounded-full flex items-center justify-center transition-all hover:scale-110">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <rect x="6" y="6" width="12" height="12"></rect>
                </svg>
            </button>
        </div>
        <div class="mt-3 bg-white/20 rounded-full h-1.5 overflow-hidden">
            <div id="progressBar" class="bg-white h-full transition-all duration-1000" style="width: 0%"></div>
        </div>
    </div>
    
    <style>
        @keyframes slide-in {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .animate-slide-in {
            animation: slide-in 0.3s ease-out;
        }
    </style>

    <script>
    // Global variables for show playback
    let showPlaybackTimers = [];
    let countdownInterval = null;
    let showStartTime = null;
    let showTotalDuration = 0;
    let currentLoopCount = 0;
    let targetLoopCount = 0;

    // Listen for play event (Livewire 3 style)
    document.addEventListener('DOMContentLoaded', () => {
        // Use Livewire.on when component is loaded
        if (typeof Livewire !== 'undefined') {
            Livewire.on('play-effect-show', (event) => {
                console.log('[Livewire Event] Received:', event);
                
                const showData = Array.isArray(event) ? event[0] : event;
                const showId = showData.show_id;
                const showName = showData.show_name || 'Effect Show';
                const duration = parseInt(showData.duration) || 60;
                const loopCount = parseInt(showData.loop_count) || 0;
                
                console.log('[Effect Show] Playing:', showName, 'Duration:', duration, 'Loop:', loopCount);
                
                // Fetch keyframes and play
                fetch(`/api/show/${showId}/keyframes`)
                    .then(r => r.json())
                    .then(data => {
                        console.log('[Effect Show] Loaded keyframes:', data.keyframes);
                        playEffectShowWithLoop(data.keyframes, showName, duration, loopCount);
                    })
                    .catch(err => console.error('[Effect Show] Error loading keyframes:', err));
            });
        } else {
            console.error('[Livewire] Not loaded yet!');
        }
    });

    function playEffectShowWithLoop(keyframes, showName, duration, loopCount) {
        console.log('[playEffectShowWithLoop] START:', {showName, duration, loopCount});
        
        // Stop any previous show
        stopShowPlayback();
        
        // Setup loop parameters
        currentLoopCount = 0;
        targetLoopCount = loopCount;
        showTotalDuration = loopCount === -1 ? duration : duration * (loopCount + 1);
        
        console.log('[playEffectShowWithLoop] Calling showCountdownPopup...');
        
        // Show mini popup immediately (full duration!)
        showCountdownPopup(showName, duration, loopCount);
        
        console.log('[playEffectShowWithLoop] Calling playEffectShow...');
        
        // Start playback IMMEDIATELY (detik itu juga!)
        playEffectShow(keyframes);
        
        // Setup loop if needed
        if (loopCount !== 0) {
            setupLoopPlayback(keyframes, duration, loopCount);
        }
        
        console.log('[playEffectShowWithLoop] DONE');
    }

    function setupLoopPlayback(keyframes, duration, loopCount) {
        const durationMs = duration * 1000;
        
        if (loopCount === -1) {
            // Loop forever
            const loopTimer = setInterval(() => {
                currentLoopCount++;
                console.log(`[Loop] Repeat #${currentLoopCount} (Forever mode)`);
                playEffectShow(keyframes);
            }, durationMs);
            
            showPlaybackTimers.push(loopTimer);
        } else {
            // Loop N times
            for (let i = 1; i <= loopCount; i++) {
                const loopTimer = setTimeout(() => {
                    currentLoopCount++;
                    console.log(`[Loop] Repeat ${currentLoopCount}/${loopCount}`);
                    playEffectShow(keyframes);
                }, durationMs * i);
                
                showPlaybackTimers.push(loopTimer);
            }
            
            // Auto-hide popup when done
            const hideTimer = setTimeout(() => {
                hideCountdownPopup();
            }, showTotalDuration * 1000);
            
            showPlaybackTimers.push(hideTimer);
        }
    }

    function playEffectShow(keyframes) {
        const MQTT_BROKER = '<?php echo e(config('mqtt.host', env('MQTT_HOST', 'localhost'))); ?>';
        
        console.log(`[Effect Show] Starting playback with ${keyframes.length} keyframes`);
        console.log('[Debug] First keyframe:', keyframes[0]);
        
        keyframes.forEach(kf => {
            // Data is already decoded as object from API (no need to JSON.parse)
            const data = kf.data;
            const decoder = kf.decoder_id || data.decoder || 1;
            const channel = kf.channel_id || data.channel || 1;
            
            console.log(`[Debug] Keyframe at ${kf.timestamp}ms: decoder=${decoder}, channel=${channel}, type=${kf.type}`);
            
            const timer = setTimeout(() => {
                if (kf.type === 'effect') {
                    // Send MQTT command to play effect
                    console.log(`[${kf.timestamp}ms] Sending effect ${data.effect} to D${decoder} CH${channel}`);
                    
                    fetch(`/api/mqtt/effect/play`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            decoder: decoder,
                            channel: channel,
                            effect: data.effect,
                            speed: data.speed || 50,
                            brightness: data.brightness || 100
                        })
                    })
                    .then(() => console.log(`[${kf.timestamp}ms] ✅ Effect ${data.effect} → D${decoder} CH${channel}`))
                    .catch(err => console.error(`[${kf.timestamp}ms] ❌ Error:`, err));
                }
                else if (kf.type === 'effect_off') {
                    // Turn off channel
                    console.log(`[${kf.timestamp}ms] Turning OFF D${decoder} CH${channel}`);
                    
                    fetch(`/api/mqtt/effect/stop`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            decoder: decoder,
                            channel: channel
                        })
                    })
                    .then(() => console.log(`[${kf.timestamp}ms] ✅ Channel OFF: D${decoder} CH${channel}`))
                    .catch(err => console.error(`[${kf.timestamp}ms] ❌ Error:`, err));
                }
                else if (kf.type === 'pump') {
                    // Control pump with decoder + channel via MQTT
                    console.log(`[${kf.timestamp}ms] Pump D${decoder} CH${channel} speed=${data.speed}%`);
                    
                    fetch(`/api/mqtt/pump/control`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({
                            decoder: decoder,
                            channel: channel,
                            speed: data.speed || 0
                        })
                    })
                    .then(() => console.log(`[${kf.timestamp}ms] ✅ Pump D${decoder} CH${channel} → Speed ${data.speed}%`))
                    .catch(err => console.error(`[${kf.timestamp}ms] ❌ Error:`, err));
                }
            }, kf.timestamp);
            
            showPlaybackTimers.push(timer);
        });
    }

    function showCountdownPopup(showName, duration, loopCount) {
        console.log('[showCountdownPopup] START:', {showName, duration, loopCount});
        
        const popup = document.getElementById('showCountdownPopup');
        const nameDisplay = document.getElementById('showNameDisplay');
        const loopInfoDisplay = document.getElementById('loopInfoDisplay');
        const totalDisplay = document.getElementById('totalDurationDisplay');
        
        console.log('[showCountdownPopup] Elements:', {popup, nameDisplay, loopInfoDisplay, totalDisplay});
        
        if (!popup) {
            console.error('[showCountdownPopup] ERROR: popup element not found!');
            return;
        }
        
        // Set show name
        nameDisplay.textContent = showName;
        
        // Set loop info
        let loopText = '';
        if (loopCount === -1) {
            loopText = '♾️ Loop Forever';
        } else if (loopCount > 0) {
            loopText = `🔁 Loop ${loopCount + 1}x Total`;
        } else {
            loopText = '▶️ Play Once';
        }
        loopInfoDisplay.textContent = loopText;
        
        // Set total duration display
        const totalDuration = loopCount === -1 ? duration : duration * (loopCount + 1);
        totalDisplay.textContent = formatTime(totalDuration);
        
        console.log('[showCountdownPopup] Setting popup visible...');
        
        // Show popup with slide-in animation
        popup.style.display = 'block';
        
        console.log('[showCountdownPopup] Popup display:', popup.style.display);
        
        // Start countdown
        showStartTime = Date.now();
        showTotalDuration = totalDuration;
        
        updateCountdown();
        countdownInterval = setInterval(updateCountdown, 1000);
        
        console.log('[showCountdownPopup] DONE - popup should be visible now!');
    }

    function updateCountdown() {
        const elapsed = Math.floor((Date.now() - showStartTime) / 1000);
        const remaining = Math.max(0, showTotalDuration - elapsed);
        
        // COUNT UP (elapsed time) instead of countdown
        const elapsedDisplay = Math.min(elapsed, showTotalDuration);
        
        // Update countdown display (show elapsed time)
        document.getElementById('countdownDisplay').textContent = formatTime(elapsedDisplay);
        
        // Update progress bar
        const progress = (elapsed / showTotalDuration) * 100;
        document.getElementById('progressBar').style.width = Math.min(100, progress) + '%';
        
        // Auto-hide if done (only for non-loop-forever shows)
        if (remaining === 0 && targetLoopCount !== -1) {
            hideCountdownPopup();
        }
    }

    function hideCountdownPopup() {
        const popup = document.getElementById('showCountdownPopup');
        popup.style.display = 'none';
        
        if (countdownInterval) {
            clearInterval(countdownInterval);
            countdownInterval = null;
        }
    }

    function stopShowPlayback() {
        console.log('[Stop] Stopping show playback');
        
        // Clear all timers
        showPlaybackTimers.forEach(timer => {
            clearTimeout(timer);
            clearInterval(timer);
        });
        showPlaybackTimers = [];
        
        // Hide popup
        hideCountdownPopup();
        
        // Turn off all channels (optional - uncomment if needed)
        // const ESP32_IP = '<?php echo e(env('ESP32_IP', '192.168.43.161')); ?>';
        // fetch(`http://${ESP32_IP}/api/all/off`, { method: 'POST' });
    }

    function formatTime(seconds) {
        const mins = Math.floor(seconds / 60);
        const secs = seconds % 60;
        return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    // Helper: Convert effect ID to RGB color (support custom RGB)
    function getEffectRGB(effectId, speed, brightness, customR, customG, customB) {
        const bright = brightness / 100;
        
        // If custom RGB provided, use it
        if (customR !== null && customR !== undefined) {
            return {
                r: Math.round(customR * bright),
                g: Math.round(customG * bright),
                b: Math.round(customB * bright)
            };
        }
        
        // Map effect ID to colors (dapat di-customize sesuai kebutuhan)
        const effectColors = {
            1: { r: 255, g: 0, b: 0 },      // Rainbow → Red
            2: { r: 255, g: 255, b: 255 },  // Strobe → White
            3: { r: 0, g: 0, b: 255 },      // Fade → Blue
            4: { r: 0, g: 255, b: 0 },      // Chase → Green
            5: { r: 255, g: 255, b: 0 },    // Blink → Yellow
            6: { r: 0, g: 255, b: 255 },    // Wave → Cyan
            7: { r: 255, g: 100, b: 0 },    // Fire → Orange
            8: { r: 0, g: 150, b: 255 },    // Ocean → Ocean Blue
            9: { r: 255, g: 0, b: 255 },    // Police → Magenta
        };
        
        const color = effectColors[effectId] || { r: 255, g: 255, b: 255 };
        
        return {
            r: Math.round(color.r * bright),
            g: Math.round(color.g * bright),
            b: Math.round(color.b * bright)
        };
    }
    </script>
</div>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\⚡show-decoder-config.blade.php ENDPATH**/ ?>