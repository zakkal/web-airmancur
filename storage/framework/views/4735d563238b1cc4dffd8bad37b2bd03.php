<div class="space-y-6">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">⏱️ Timer Show Editor</h2>
        <p class="text-gray-600">Create choreographed fountain shows without audio - pure timer based control</p>
    </div>

    <!-- Show Configuration -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h3 class="text-lg font-semibold mb-6 text-gray-900">Show Configuration</h3>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Show Name</label>
                <input type="text" wire:model="name" placeholder="Auto-generated if empty" 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                <p class="text-xs text-gray-500 mt-1">Leave empty to auto-generate</p>
            </div>
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Duration (seconds)</label>
                <input type="number" wire:model.live="duration" min="10" max="600" step="1"
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                <p class="text-xs text-gray-500 mt-1">Total show duration (10s - 600s)</p>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                <textarea wire:model="description" rows="2" placeholder="Describe your timer show..."
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Loop Mode</label>
                <select wire:model="loopCount" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                    <option value="0">Play Once (No Loop)</option>
                    <option value="-1">Loop Forever</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 10; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($i); ?>">Loop <?php echo e($i); ?>x</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>
        </div>
    </div>

    <!-- Timeline Editor with Drag & Drop -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200" 
         x-data="{ 
             showEffectModal: false, 
             showErrorModal: false,
             errorMessage: '',
             draggedEffect: { id: 0, name: '' },
             effectTime: '',
             effectEndTime: '',
             effectSpeed: 50,
             effectBrightness: 100,
             effectDecoder: 1,
             effectChannel: 1
         }"
         x-init="console.log('Alpine.js initialized for timer editor drag-drop')"
         <?php echo $__env->yieldSection(); ?>-error.window="showErrorModal = true; errorMessage = $event.detail.message; console.log('Error modal triggered:', $event.detail.message)">
        <h3 class="text-lg font-semibold mb-6 text-gray-900">Timeline Editor - Drag Effects ke Timeline</h3>
        
        <!-- Effects Palette (Drag Source) -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-3">Available Effects - Drag ke Timeline</label>
            <div class="grid grid-cols-3 gap-3">
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 1, name: 'Rainbow' }; $event.dataTransfer.effectAllowed = 'copy'; console.log('Dragging Rainbow');"
                     class="cursor-move bg-gradient-to-r from-red-500 via-yellow-500 to-blue-500 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    🌈 Rainbow
                </div>
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 2, name: 'Strobe' }; $event.dataTransfer.effectAllowed = 'copy';"
                     class="cursor-move bg-gray-800 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    ⚡ Strobe
                </div>
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 3, name: 'Fade' }; $event.dataTransfer.effectAllowed = 'copy';"
                     class="cursor-move bg-indigo-600 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    🌊 Fade
                </div>
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 4, name: 'Chase' }; $event.dataTransfer.effectAllowed = 'copy';"
                     class="cursor-move bg-emerald-600 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    🏃 Chase
                </div>
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 5, name: 'Blink' }; $event.dataTransfer.effectAllowed = 'copy';"
                     class="cursor-move bg-amber-600 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    💡 Blink
                </div>
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 6, name: 'Wave' }; $event.dataTransfer.effectAllowed = 'copy';"
                     class="cursor-move bg-blue-600 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    🌀 Wave
                </div>
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 7, name: 'Fire' }; $event.dataTransfer.effectAllowed = 'copy';"
                     class="cursor-move bg-red-600 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    🔥 Fire
                </div>
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 8, name: 'Ocean' }; $event.dataTransfer.effectAllowed = 'copy';"
                     class="cursor-move bg-cyan-600 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    🌊 Ocean
                </div>
                <div draggable="true" 
                     @dragstart="draggedEffect = { id: 9, name: 'Police' }; $event.dataTransfer.effectAllowed = 'copy';"
                     class="cursor-move bg-gradient-to-r from-red-600 to-blue-600 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none">
                    🚨 Police
                </div>
            </div>
            
            <!-- Saved Custom Effects from Channel Configuration -->
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(isset($savedEffects) && $savedEffects->count() > 0): ?>
            <div class="mt-6">
                <div class="flex items-center justify-between mb-3">
                    <label class="block text-sm font-medium text-gray-700">Custom Effects (from Channel Config)</label>
                    <span class="px-2 py-1 bg-purple-100 text-purple-700 text-xs font-semibold rounded"><?php echo e($savedEffects->count()); ?> saved</span>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $savedEffects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $effect): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div draggable="true" 
                         @dragstart="draggedEffect = { id: 'custom_<?php echo e($effect->id); ?>', name: '<?php echo e($effect->name); ?>', rgb_r: <?php echo e($effect->rgb_r); ?>, rgb_g: <?php echo e($effect->rgb_g); ?>, rgb_b: <?php echo e($effect->rgb_b); ?> }; $event.dataTransfer.effectAllowed = 'copy';"
                         class="cursor-move bg-gradient-to-br from-purple-500 to-pink-500 text-white px-4 py-3 rounded-lg font-semibold text-center hover:shadow-lg transition select-none border-2 border-purple-300">
                        <div class="flex items-center justify-center space-x-2">
                            <div class="w-5 h-5 rounded-full border-2 border-white shadow" style="background-color: rgb(<?php echo e($effect->rgb_r); ?>, <?php echo e($effect->rgb_g); ?>, <?php echo e($effect->rgb_b); ?>);"></div>
                            <span class="text-sm">✨ <?php echo e($effect->name); ?></span>
                        </div>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Timeline Drop Zone -->
        <div class="mb-6">
            <label class="block text-sm font-medium text-gray-700 mb-3">Timeline - Drop Effect di Sini</label>
            <div @drop.prevent="console.log('Dropped!'); showEffectModal = true" 
                 @dragover.prevent="$el.classList.add('border-blue-500', 'bg-blue-100'); console.log('Drag over')"
                 @dragleave="$el.classList.remove('border-blue-500', 'bg-blue-100')"
                 class="border-4 border-dashed border-gray-300 rounded-lg p-8 min-h-[150px] bg-gray-50 transition-all duration-200">
                <div class="text-center text-gray-500 pointer-events-none">
                    <svg class="w-12 h-12 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <p class="font-medium">Drag effect ke sini untuk menambahkan ke timeline</p>
                    <p class="text-sm mt-1">Atur waktu, speed, dan brightness setelah drop</p>
                </div>
            </div>
        </div>

        <!-- Effect Configuration Modal -->
        <div x-show="showEffectModal" 
             x-cloak
             class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
             @click.self="showEffectModal = false">
            <div class="bg-white rounded-xl shadow-2xl w-96 max-w-full mx-4 overflow-hidden">
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-3">
                    <h4 class="text-base font-bold text-white flex items-center space-x-2">
                        <span>Atur Effect:</span>
                        <span class="bg-white/20 px-2 py-0.5 rounded text-sm" x-text="draggedEffect.name"></span>
                    </h4>
                </div>
                
                <!-- Body -->
                <div class="p-4 space-y-3 bg-gray-50">
                    <!-- Time Input -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                            🕐 Start Time (format: menit:detik, contoh: 1:30)
                        </label>
                        <input type="text" 
                               x-model="effectTime"
                               placeholder="0:00"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                        <p class="text-xs text-gray-500 mt-1">Kapan effect ini dimulai</p>
                    </div>
                    
                    <!-- End Time Input -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                            ⏱️ End Time (Optional - format: menit:detik)
                        </label>
                        <input type="text" 
                               x-model="effectEndTime"
                               placeholder="0:00 (kosongkan = tidak mati otomatis)"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                        <p class="text-xs text-gray-500 mt-1">Kapan effect ini mati (optional)</p>
                    </div>

                    <!-- Decoder & Channel Selection -->
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                                🎚️ Decoder
                            </label>
                            <select x-model="effectDecoder" wire:model.live="effectDecoder"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $decoders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decoder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($decoder->id); ?>"><?php echo e($decoder->name); ?> (<?php echo e($decoder->channels->count()); ?>ch)</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                                📍 Channel
                            </label>
                            <select x-model="effectChannel"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 30; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($i); ?>">Ch <?php echo e($i); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </div>
                    </div>

                    <!-- Speed Control -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                            ⚡ Speed: <span class="font-bold text-blue-600" x-text="effectSpeed + '%'"></span>
                        </label>
                        <input type="range" 
                               x-model="effectSpeed"
                               min="1" 
                               max="100" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                            <span>Lambat</span>
                            <span>Cepat</span>
                        </div>
                    </div>

                    <!-- Brightness Control -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-1.5">
                            💡 Brightness: <span class="font-bold text-blue-600" x-text="effectBrightness + '%'"></span>
                        </label>
                        <input type="range" 
                               x-model="effectBrightness"
                               min="0" 
                               max="100" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        <div class="flex justify-between text-xs text-gray-500 mt-1">
                            <span>Gelap</span>
                            <span>Terang</span>
                        </div>
                    </div>
                    
                    <div class="bg-blue-50 border-l-4 border-blue-400 p-2 rounded text-xs text-blue-700">
                        💡 Effect akan diterapkan ke Decoder <span x-text="effectDecoder"></span> Channel <span x-text="effectChannel"></span>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-white px-4 py-3 flex space-x-2 border-t border-gray-200">
                    <button @click="showEffectModal = false" 
                            class="flex-1 px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg font-medium transition cursor-pointer text-sm active:scale-95">
                        Batal
                    </button>
                    <button @click="
                        if (effectTime) {
                            // Parse start time
                            const parts = effectTime.split(':');
                            let startMs = 0;
                            if (parts.length === 2) {
                                const minutes = parseInt(parts[0]) || 0;
                                const seconds = parseInt(parts[1]) || 0;
                                startMs = (minutes * 60 + seconds) * 1000;
                            } else {
                                const seconds = parseInt(effectTime) || 0;
                                startMs = seconds * 1000;
                            }
                            
                            // Parse end time if provided
                            let endMs = 0;
                            if (effectEndTime) {
                                const endParts = effectEndTime.split(':');
                                if (endParts.length === 2) {
                                    const minutes = parseInt(endParts[0]) || 0;
                                    const seconds = parseInt(endParts[1]) || 0;
                                    endMs = (minutes * 60 + seconds) * 1000;
                                } else {
                                    const seconds = parseInt(effectEndTime) || 0;
                                    endMs = seconds * 1000;
                                }
                            }
                            
                            // Pass RGB data if it's a custom effect
                            const rgbR = draggedEffect.rgb_r !== undefined ? draggedEffect.rgb_r : null;
                            const rgbG = draggedEffect.rgb_g !== undefined ? draggedEffect.rgb_g : null;
                            const rgbB = draggedEffect.rgb_b !== undefined ? draggedEffect.rgb_b : null;
                            
                            $wire.call('addEffectKeyframeWithDuration', draggedEffect.id, draggedEffect.name, startMs, endMs, effectSpeed, effectBrightness, effectDecoder, effectChannel, rgbR, rgbG, rgbB);
                            
                            showEffectModal = false;
                            effectTime = '';
                            effectEndTime = '';
                            effectSpeed = 50;
                            effectBrightness = 100;
                            effectDecoder = 1;
                            effectChannel = 1;
                        }
                    " 
                            class="flex-1 px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg font-semibold transition cursor-pointer text-sm active:scale-95 shadow-lg">
                        ✓ Tambahkan
                    </button>
                </div>
            </div>
        </div>

        <!-- ERROR MODAL -->
        <div x-show="showErrorModal" 
             x-cloak
             class="fixed inset-0 bg-black/60 flex items-center justify-center z-50 backdrop-blur-sm"
             @click.self="showErrorModal = false">
            <div class="bg-white rounded-2xl shadow-2xl w-96 max-w-full mx-4 overflow-hidden transform transition-all"
                 x-show="showErrorModal"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100">
                
                <!-- Header -->
                <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
                    <div class="flex items-center space-x-3">
                        <div class="bg-white/20 p-2 rounded-full">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-white">⚠️ Conflict Detected!</h3>
                    </div>
                </div>
                
                <!-- Body -->
                <div class="p-6 bg-gray-50">
                    <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-r-lg mb-4">
                        <p class="text-red-900 font-semibold text-sm leading-relaxed" x-text="errorMessage"></p>
                    </div>
                    
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                        <p class="text-xs text-blue-800">
                            💡 <strong>Tips:</strong> Channel yang sama hanya bisa dipakai sekali per timestamp. Gunakan waktu yang berbeda atau channel yang berbeda.
                        </p>
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="bg-white px-6 py-4 border-t border-gray-200">
                    <button @click="showErrorModal = false" 
                            class="w-full px-4 py-3 bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white rounded-lg font-semibold transition cursor-pointer active:scale-95 shadow-lg">
                        ✓ Mengerti
                    </button>
                </div>
            </div>
        </div>

        <!-- Manual Add Keyframe - COMPACT -->
        <div class="mt-3" x-data="{ 
            startTimeInput: '0:00', 
            endTimeInput: '0:00',
            parseTimeToMs: function(timeStr) {
                if (!timeStr) return 0;
                const parts = timeStr.split(':');
                if (parts.length === 2) {
                    const minutes = parseInt(parts[0]) || 0;
                    const seconds = parseInt(parts[1]) || 0;
                    return (minutes * 60 + seconds) * 1000;
                }
                return 0;
            },
            updateStartTime: function() {
                $wire.set('currentTime', this.parseTimeToMs(this.startTimeInput));
            },
            updateEndTime: function() {
                $wire.set('endTime', this.parseTimeToMs(this.endTimeInput));
            }
        }">
            <div class="p-3 bg-gray-50 rounded-lg border border-gray-200">
                <div class="grid grid-cols-1 md:grid-cols-6 gap-2 mb-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">⏱️ Start (mm:ss)</label>
                        <input type="text" 
                               x-model="startTimeInput"
                               @input="updateStartTime()"
                               placeholder="0:00" 
                               class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">🛑 End (mm:ss)</label>
                        <input type="text"
                               x-model="endTimeInput"
                               @input="updateEndTime()"
                               placeholder="0:05" 
                               class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Type</label>
                        <select wire:model.live="selectedType" class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                            <option value="effect">Effect</option>
                            <option value="pump">Pump</option>
                            <option value="led">LED</option>
                        </select>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedType === 'effect'): ?>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Effect</label>
                        <select wire:model="effectId" class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                            <option value="1">Rainbow</option>
                            <option value="2">Strobe</option>
                            <option value="3">Fade</option>
                            <option value="4">Chase</option>
                            <option value="5">Blink</option>
                            <option value="6">Wave</option>
                            <option value="7">Fire</option>
                            <option value="8">Ocean</option>
                            <option value="9">Police</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Decoder</label>
                        <select wire:model.live="effectDecoder" class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $decoders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decoder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($decoder->id); ?>"><?php echo e($decoder->name); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Channel (1-30)</label>
                        <input type="number" wire:model="effectChannel" min="1" max="30"
                               class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                    </div>
                    <?php elseif($selectedType === 'pump'): ?>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Decoder</label>
                        <select wire:model.live="pumpDecoder" class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $decoders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decoder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($decoder->id); ?>"><?php echo e($decoder->name); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Channel (1-30)</label>
                        <input type="number" wire:model="pumpId" min="1" max="30"
                               class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Speed: <?php echo e($pumpSpeed); ?>%</label>
                        <input type="range" wire:model.live="pumpSpeed" min="0" max="100" class="w-full">
                    </div>
                    <?php elseif($selectedType === 'led'): ?>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Red: <?php echo e($ledRed); ?></label>
                        <input type="range" wire:model.live="ledRed" min="0" max="255" class="w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Green: <?php echo e($ledGreen); ?></label>
                        <input type="range" wire:model.live="ledGreen" min="0" max="255" class="w-full">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1">Blue: <?php echo e($ledBlue); ?></label>
                        <input type="range" wire:model.live="ledBlue" min="0" max="255" class="w-full">
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <button type="button" wire:click="addKeyframe"
                        class="w-full px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded text-sm font-medium transition">
                    ➕ Add Keyframe
                </button>
            </div>
        </div>
    </div>

    <!-- Keyframes List - COMPACT -->
    <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
        <h3 class="text-base font-semibold mb-3 text-gray-900 flex items-center justify-between">
            <span class="flex items-center">
                <span class="bg-blue-100 text-blue-600 px-2 py-1 rounded mr-2 text-xs">3</span>
                Keyframes List
            </span>
            <span class="bg-gray-200 text-gray-700 px-3 py-1 rounded-full text-xs font-bold"><?php echo e(count($keyframes)); ?></span>
        </h3>
        
        <div class="space-y-1.5 max-h-80 overflow-y-auto">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $keyframes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $keyframe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="flex items-center justify-between p-2 bg-gray-50 rounded hover:bg-gray-100 transition border border-gray-200">
                <div class="flex items-center space-x-2 flex-1 text-xs">
                    <div class="bg-gray-800 text-white px-2 py-1 rounded font-mono font-bold">
                        <?php echo e(gmdate('i:s', floor($keyframe['timestamp'] / 1000))); ?>

                    </div>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keyframe['type'] === 'effect'): ?>
                    <span class="px-2 py-1 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded font-bold">🎨 <?php echo e($keyframe['data']['effect_name'] ?? 'Effect'); ?></span>
                    <span class="text-gray-600">Spd:<?php echo e($keyframe['data']['speed'] ?? 50); ?>%</span>
                    <span class="text-gray-600">Br:<?php echo e($keyframe['data']['brightness'] ?? 100); ?>%</span>
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded font-medium">D<?php echo e($keyframe['decoder_id'] ?? 1); ?>C<?php echo e($keyframe['channel_id'] ?? 1); ?></span>
                    
                    <?php elseif($keyframe['type'] === 'led'): ?>
                    <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded font-bold">💡 LED</span>
                    <div class="w-6 h-6 rounded border-2 border-gray-300" style="background-color: rgb(<?php echo e($keyframe['data']['red']); ?>, <?php echo e($keyframe['data']['green']); ?>, <?php echo e($keyframe['data']['blue']); ?>);"></div>
                    <span class="text-gray-600 font-mono"><?php echo e($keyframe['data']['red']); ?>,<?php echo e($keyframe['data']['green']); ?>,<?php echo e($keyframe['data']['blue']); ?></span>
                    
                    <?php elseif($keyframe['type'] === 'pump'): ?>
                    <span class="px-2 py-1 bg-cyan-100 text-cyan-700 rounded font-bold">🌊 PUMP</span>
                    <span class="text-gray-600"><?php echo e($keyframe['data']['speed'] ?? 0); ?>%</span>
                    <span class="px-2 py-0.5 bg-blue-100 text-blue-700 rounded font-medium">D<?php echo e($keyframe['decoder_id'] ?? 1); ?>C<?php echo e($keyframe['channel_id'] ?? 1); ?></span>
                    
                    <?php elseif($keyframe['type'] === 'effect_off'): ?>
                    <span class="px-2 py-1 bg-red-100 text-red-700 rounded font-bold">⏹️ OFF</span>
                    <span class="text-gray-600">D<?php echo e($keyframe['decoder_id'] ?? 1); ?>C<?php echo e($keyframe['channel_id'] ?? 1); ?></span>
                    
                    <?php else: ?>
                    <span class="px-2 py-1 bg-gray-200 text-gray-700 rounded font-bold">❓ <?php echo e($keyframe['type']); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <button type="button" wire:click="removeKeyframe(<?php echo e($index); ?>)"
                        class="px-2 py-1 bg-red-500 hover:bg-red-600 text-white rounded text-xs font-bold transition">
                    ✕
                </button>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <div class="text-center py-8 border-2 border-dashed border-gray-300 rounded-lg bg-gray-50">
                <svg class="w-10 h-10 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <p class="text-gray-500 text-sm font-medium">No keyframes yet</p>
                <p class="text-gray-400 text-xs">Drag effects atau gunakan manual add</p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Save Section - COMPACT -->
    <div class="bg-white rounded-lg shadow-sm p-4 border border-gray-200">
        <div class="flex justify-between items-center">
            <a href="/show-decoder-config" 
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded hover:bg-gray-300 font-medium text-sm transition">
                ← Cancel
            </a>
            <button type="button" wire:click="saveShow"
                    class="px-6 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded font-bold text-sm transition shadow-lg">
                💾 Save Show
            </button>
        </div>
    </div>

    <!-- Flash Messages - COMPACT -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('message')): ?>
    <div class="fixed bottom-4 right-4 bg-green-600 text-white px-4 py-2 rounded-lg shadow-xl z-50 text-sm font-medium">
        ✅ <?php echo e(session('message')); ?>

    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('error')): ?>
    <div class="fixed bottom-4 right-4 bg-red-600 text-white px-4 py-2 rounded-lg shadow-xl z-50 text-sm font-medium">
        ❌ <?php echo e(session('error')); ?>

    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<style>
    [x-cloak] { display: none !important; }
</style><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\show-timer-editor.blade.php ENDPATH**/ ?>