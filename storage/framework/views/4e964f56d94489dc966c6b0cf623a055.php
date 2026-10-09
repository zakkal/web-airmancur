<div class="space-y-6">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Choreography Editor</h2>
        <p class="text-gray-600">Create synchronized fountain shows with music and lighting</p>
    </div>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$audioUploaded): ?>
    <!-- Upload Audio Section -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h3 class="text-lg font-semibold mb-4 text-gray-900">Upload Music</h3>
        
        <input type="file" wire:model="audioFile" accept="audio/*" class="hidden" id="audioUpload">
        
        <!-- Upload State -->
        <label for="audioUpload" class="cursor-pointer block">
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8 text-center hover:border-blue-600 hover:bg-gray-50 transition">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                </svg>
                <p class="text-gray-900 font-semibold mb-1">Click to upload audio file</p>
                <p class="text-gray-500 text-sm">MP3, WAV, OGG up to 10MB</p>
            </div>
        </label>
        
        <!-- Loading State - SIMPLE & WORKING -->
        <div wire:loading wire:target="audioFile" class="mt-4">
            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 rounded-xl p-5">
                <div class="flex items-center space-x-3">
                    <svg class="animate-spin h-6 w-6 text-blue-600" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <div class="flex-1">
                        <p class="text-blue-900 font-bold text-sm">Uploading & Processing Audio...</p>
                        <p class="text-blue-600 text-xs">This may take 30-60 seconds depending on file size</p>
                    </div>
                </div>
                
                <!-- Animated Dots -->
                <div class="flex items-center justify-center space-x-2 mt-4">
                    <div class="w-2 h-2 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 0ms"></div>
                    <div class="w-2 h-2 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 150ms"></div>
                    <div class="w-2 h-2 bg-blue-500 rounded-full animate-bounce" style="animation-delay: 300ms"></div>
                </div>
                
                <p class="text-xs text-blue-700 mt-3 text-center font-medium">
                    Please don't close or refresh this page
                </p>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($audioUploaded): ?>
    <!-- Show Details (After Upload) -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h3 class="text-lg font-semibold mb-6 text-gray-900">Show Details</h3>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Show Name</label>
                <input type="text" wire:model="name" placeholder="Auto-generated from filename" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                <p class="text-xs text-gray-500 mt-1">Leave empty to auto-generate</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Duration</label>
                <div class="px-4 py-2.5 bg-gray-50 border border-gray-300 rounded-lg text-gray-900 font-medium">
                    <?php echo e(gmdate('i:s', $duration)); ?> (<?php echo e($duration); ?> seconds)
                </div>
            </div>

            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                <textarea wire:model="description" rows="2" placeholder="Describe your choreography show..." class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition"></textarea>
            </div>

            <!-- Thumbnail Upload -->
            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-2">Show Thumbnail (Optional)</label>
                <input type="file" wire:model="thumbnail" accept="image/*" class="hidden" id="thumbnailUpload">
                
                <div class="flex items-start gap-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($thumbnail): ?>
                        <div class="relative">
                            <img src="<?php echo e($thumbnail->temporaryUrl()); ?>" alt="Preview" class="w-24 h-24 object-cover rounded-lg border-2 border-blue-500">
                            <button type="button" wire:click="$set('thumbnail', null)" class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600">
                                ×
                            </button>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <label for="thumbnailUpload" class="cursor-pointer flex-1">
                        <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 text-center hover:border-blue-600 hover:bg-gray-50 transition">
                            <svg class="w-8 h-8 text-gray-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-gray-700 font-medium text-sm"><?php echo e($thumbnail ? 'Change thumbnail' : 'Upload thumbnail image'); ?></p>
                            <p class="text-gray-500 text-xs mt-1">JPG, PNG up to 2MB</p>
                        </div>
                    </label>
                </div>
                <p class="text-xs text-gray-500 mt-2">💡 Upload a fountain show image to display in Analytics</p>
            </div>

            <!-- Audio Player -->
            <div class="lg:col-span-2">
                <label class="block text-sm font-medium text-gray-700 mb-3">Audio Preview</label>
                <div class="bg-gray-50 border border-gray-300 rounded-lg p-4">
                    <div class="flex items-center space-x-3 mb-3">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                        </svg>
                        <span class="text-sm text-gray-700 font-medium flex-1"><?php echo e($audioFile->getClientOriginalName()); ?></span>
                        <label for="audioUpload" class="cursor-pointer text-sm text-blue-600 hover:text-blue-700 font-medium">
                            Change
                        </label>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($audioPreviewPath): ?>
                    <audio controls class="w-full" id="audioPreview">
                        <source src="<?php echo e(asset('storage/' . $audioPreviewPath)); ?>" type="audio/mpeg">
                        Your browser does not support the audio element.
                    </audio>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <input type="file" wire:model="audioFile" accept="audio/*" class="hidden" id="audioUpload">
            </div>
        </div>
    </div>

    <!-- Timeline Editor with Drag & Drop -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200" 
         x-data="{ 
             showEffectModal: false, 
             draggedEffect: { id: 0, name: '' },
             effectTime: '',
             effectSpeed: 50,
             effectBrightness: 100
         }"
         x-init="console.log('Alpine.js initialized for drag-drop')">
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

        <!-- Effect Configuration Modal - COMPACT VERSION -->
        <div x-show="showEffectModal" 
             x-cloak
             class="fixed inset-0 bg-black/40 flex items-center justify-center z-50"
             @click.self="showEffectModal = false">
            <div class="bg-white rounded-xl shadow-2xl w-80 max-w-full mx-4 overflow-hidden">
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
                            🕐 Waktu (format: menit:detik, contoh: 1:30)
                        </label>
                        <input type="text" 
                               x-model="effectTime"
                               placeholder="0:00"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-sm bg-white">
                        <p class="text-xs text-gray-500 mt-1">Kapan effect ini dimulai</p>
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
                        💡 Atur waktu, speed, dan brightness setelah drop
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
                            const parts = effectTime.split(':');
                            let totalMs = 0;
                            if (parts.length === 2) {
                                const minutes = parseInt(parts[0]) || 0;
                                const seconds = parseInt(parts[1]) || 0;
                                totalMs = (minutes * 60 + seconds) * 1000;
                            } else {
                                const seconds = parseInt(effectTime) || 0;
                                totalMs = seconds * 1000;
                            }
                            $wire.call('addEffectKeyframe', draggedEffect.id, draggedEffect.name, totalMs, effectSpeed, effectBrightness);
                            showEffectModal = false;
                            effectTime = '';
                            effectSpeed = 50;
                            effectBrightness = 100;
                        }
                    " 
                            class="flex-1 px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white rounded-lg font-semibold transition cursor-pointer text-sm active:scale-95 shadow-lg">
                        ✓ Tambahkan
                    </button>
                </div>
            </div>
        </div>

        <!-- Manual Add (Alternative) -->
        <details class="mb-6">
            <summary class="cursor-pointer text-sm font-medium text-gray-700 hover:text-blue-600">Manual Add Keyframe (Alternative)</summary>
            <div class="mt-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Current Time (milliseconds)</label>
                    <input type="number" wire:model="currentTime" step="100" min="0" placeholder="0" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Keyframe Type</label>
                        <select wire:model="selectedType" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                            <option value="led">LED Color</option>
                            <option value="pump">Pump Control</option>
                        </select>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedType === 'led'): ?>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Red: <?php echo e($ledRed); ?></label>
                            <input type="range" wire:model.live="ledRed" min="0" max="255" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Green: <?php echo e($ledGreen); ?></label>
                            <input type="range" wire:model.live="ledGreen" min="0" max="255" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Blue: <?php echo e($ledBlue); ?></label>
                            <input type="range" wire:model.live="ledBlue" min="0" max="255" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>
                        <div class="h-20 rounded-lg border-2 border-gray-300" style="background-color: rgb(<?php echo e($ledRed); ?>, <?php echo e($ledGreen); ?>, <?php echo e($ledBlue); ?>);"></div>
                    </div>
                    <?php else: ?>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Pump ID</label>
                            <select wire:model="pumpId" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition">
                                <option value="1">Pump 1</option>
                                <option value="2">Pump 2</option>
                                <option value="3">Pump 3</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Speed: <?php echo e($pumpSpeed); ?>%</label>
                            <input type="range" wire:model.live="pumpSpeed" min="0" max="100" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                        </div>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <button type="button"
                        wire:click="addKeyframe"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-50"
                        class="w-full px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition cursor-pointer active:scale-95">
                    <span wire:loading.remove wire:target="addKeyframe">Add Keyframe at <?php echo e($currentTime); ?>ms</span>
                    <span wire:loading wire:target="addKeyframe">Adding...</span>
                </button>
            </div>
        </details>
    </div>

    <!-- Keyframes List -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <h3 class="text-lg font-semibold mb-6 text-gray-900">
            Keyframes (<?php echo e(count($keyframes)); ?>)
        </h3>
        
        <div class="space-y-2 max-h-96 overflow-y-auto">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $keyframes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $keyframe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition border border-gray-200">
                <div class="flex items-center space-x-4 flex-1">
                    <div class="bg-gray-900 text-white px-3 py-1.5 rounded-lg font-mono text-sm font-medium">
                        <?php echo e(gmdate('i:s', floor($keyframe['timestamp'] / 1000))); ?>.<?php echo e(str_pad($keyframe['timestamp'] % 1000, 3, '0', STR_PAD_LEFT)); ?>

                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keyframe['type'] === 'effect'): ?>
                    <div class="px-3 py-1.5 bg-gradient-to-r from-purple-500 to-pink-500 text-white rounded-lg font-medium text-sm">
                        🎨 EFFECT
                    </div>
                    <span class="text-sm text-gray-900 font-semibold"><?php echo e($keyframe['data']['effect_name'] ?? 'Effect ' . $keyframe['data']['effect_id']); ?></span>
                    <span class="text-xs text-gray-600 bg-gray-200 px-2 py-1 rounded">Speed: <?php echo e($keyframe['data']['speed'] ?? 50); ?>%</span>
                    <span class="text-xs text-gray-600 bg-gray-200 px-2 py-1 rounded">Brightness: <?php echo e($keyframe['data']['brightness'] ?? 100); ?>%</span>
                    <?php elseif($keyframe['type'] === 'led'): ?>
                    <div class="px-3 py-1.5 bg-blue-100 text-blue-700 rounded-lg font-medium text-sm">
                        LED
                    </div>
                    <div class="flex items-center space-x-2">
                        <div class="w-10 h-10 rounded-lg border-2 border-gray-300" style="background-color: rgb(<?php echo e($keyframe['data']['red']); ?>, <?php echo e($keyframe['data']['green']); ?>, <?php echo e($keyframe['data']['blue']); ?>);"></div>
                        <span class="text-sm text-gray-600 font-mono">RGB(<?php echo e($keyframe['data']['red']); ?>, <?php echo e($keyframe['data']['green']); ?>, <?php echo e($keyframe['data']['blue']); ?>)</span>
                    </div>
                    <?php else: ?>
                    <div class="px-3 py-1.5 bg-gray-200 text-gray-700 rounded-lg font-medium text-sm">
                        PUMP
                    </div>
                    <span class="text-sm text-gray-600">Pump <?php echo e($keyframe['data']['pump_id']); ?> - <?php echo e($keyframe['data']['speed']); ?>%</span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                <button type="button"
                        wire:click="removeKeyframe(<?php echo e($index); ?>)"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-50"
                        class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition font-medium text-sm cursor-pointer active:scale-95">
                    <span wire:loading.remove wire:target="removeKeyframe(<?php echo e($index); ?>)">Remove</span>
                    <span wire:loading wire:target="removeKeyframe(<?php echo e($index); ?>)">...</span>
                </button>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <div class="text-center py-12 border-2 border-dashed border-gray-300 rounded-lg">
                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                <p class="text-gray-500 font-medium">No keyframes added yet</p>
                <p class="text-gray-400 text-sm mt-1">Drag effects ke timeline atau manual add keyframe</p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="flex justify-end space-x-3">
        <a href="/show-manager" wire:navigate class="px-6 py-2.5 bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 rounded-lg font-medium transition cursor-pointer">
            Cancel
        </a>
        <button type="button"
                wire:click="saveShow"
                wire:loading.attr="disabled"
                wire:loading.class="opacity-50"
                class="px-6 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition cursor-pointer active:scale-95">
            <span wire:loading.remove wire:target="saveShow">Save Show</span>
            <span wire:loading wire:target="saveShow">Saving...</span>
        </button>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('message')): ?>
    <div class="fixed bottom-4 right-4 bg-gray-900 text-white px-6 py-3 rounded-lg shadow-lg">
        <?php echo e(session('message')); ?>

    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>


<?php $__env->startPush('scripts'); ?>
<script>
// Track Livewire file upload progress
document.addEventListener('livewire:init', () => {
    Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
        // Track upload progress
        succeed(({ snapshot, effect }) => {
            if (component.uploadProgress !== undefined) {
                // Simulate progress for better UX
                let progress = 0;
                const interval = setInterval(() => {
                    progress += 10;
                    if (progress <= 90) {
                        component.$set('uploadProgress', progress);
                    } else {
                        clearInterval(interval);
                    }
                }, 200);
            }
        });
    });
});
</script>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\projectwater\resources\views/livewire/choreography-editor.blade.php ENDPATH**/ ?>