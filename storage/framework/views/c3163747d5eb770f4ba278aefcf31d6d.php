<div class="space-y-6">
    <!-- Header -->
    <div class="mb-8">
        <h2 class="text-3xl font-bold text-gray-900 mb-2">Manual Control</h2>
        <p class="text-gray-600">Direct control of LED lights, effects, and water pumps</p>
    </div>

    <!-- Decoder & Channel Selection -->
    <div class="bg-gradient-to-r from-cyan-500 to-blue-600 rounded-lg shadow-md p-6 mb-6">
        <h3 class="text-lg font-semibold text-white mb-4">🎯 Target Selection</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <!-- Decoder Selection -->
            <div>
                <label class="block text-sm font-medium text-white mb-2">Decoder</label>
                <select wire:model.live="selectedDecoderId" class="w-full px-4 py-2 border rounded-lg bg-white focus:ring-2 focus:ring-cyan-300">
                    <option value="">Select Decoder...</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $decoders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decoder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($decoder->id); ?>">Decoder <?php echo e($decoder->id); ?> (<?php echo e($decoder->name); ?>)</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>

            <!-- Channel Selection -->
            <div>
                <label class="block text-sm font-medium text-white mb-2">Channel</label>
                <select wire:model.live="selectedChannelId" class="w-full px-4 py-2 border rounded-lg bg-white focus:ring-2 focus:ring-cyan-300" <?php echo e(!$selectedDecoderId ? 'disabled' : ''); ?>>
                    <option value="">Select Channel...</option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $channels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($channel->id); ?>">Channel <?php echo e($channel->channel_number); ?> - <?php echo e($channel->name); ?></option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>
            </div>
        </div>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedDecoderId && $selectedChannelId): ?>
            <div class="mt-4 px-4 py-2 bg-white/20 rounded-lg text-white text-sm">
                ✅ Target: <strong>Decoder <?php echo e($selectedDecoderId); ?></strong> → <strong>Channel <?php echo e($selectedChannelId); ?></strong>
            </div>
        <?php else: ?>
            <div class="mt-4 px-4 py-2 bg-yellow-500/30 rounded-lg text-white text-sm">
                ⚠️ Please select decoder and channel to control lights
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Flash Messages -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('message')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?php echo e(session('message')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline"><?php echo e(session('error')); ?></span>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Direct ESP32 Control (Fast Mode) -->
    <!-- Effects Control Panel -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">🎨 Light Effects</h3>
            <span class="px-3 py-1 rounded-full text-xs font-medium <?php echo e($effectRunning ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800'); ?>">
                <?php echo e($effectRunning ? 'Running' : 'Stopped'); ?>

            </span>
        </div>

        <!-- Effect Selection Grid -->
        <div class="grid grid-cols-3 md:grid-cols-5 lg:grid-cols-10 gap-2 mb-6">
            <button wire:click="$set('selectedEffect', 1)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 1 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Rainbow
            </button>
            <button wire:click="$set('selectedEffect', 2)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 2 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Strobe
            </button>
            <button wire:click="$set('selectedEffect', 3)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 3 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Fade
            </button>
            <button wire:click="$set('selectedEffect', 4)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 4 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Chase
            </button>
            <button wire:click="$set('selectedEffect', 5)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 5 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Blink
            </button>
            <button wire:click="$set('selectedEffect', 6)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 6 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Wave
            </button>
            <button wire:click="$set('selectedEffect', 7)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 7 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Fire
            </button>
            <button wire:click="$set('selectedEffect', 8)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 8 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Ocean
            </button>
            <button wire:click="$set('selectedEffect', 9)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 9 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Police
            </button>
            <button wire:click="$set('selectedEffect', 10)" class="px-4 py-3 rounded-lg border-2 text-sm font-medium transition cursor-pointer <?php echo e($selectedEffect == 10 ? 'border-blue-600 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:border-blue-400'); ?>">
                Pump Chase
            </button>
        </div>

        <!-- Effect Controls -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
            <!-- Speed Control -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center justify-between">
                    <span>Effect Speed</span>
                    <span class="font-mono text-sm text-gray-900"><?php echo e($effectSpeed); ?>%</span>
                </label>
                <input type="range" 
                    wire:model.live="effectSpeed" 
                    wire:change="updateEffectSpeed"
                    min="1" max="100" 
                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>Slow</span>
                    <span>Fast</span>
                </div>
            </div>

            <!-- Master Brightness -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2 flex items-center justify-between">
                    <span>Master Brightness</span>
                    <span class="font-mono text-sm text-gray-900"><?php echo e($masterBrightness); ?>%</span>
                </label>
                <input type="range" 
                    wire:model.live="masterBrightness" 
                    wire:change="updateMasterBrightness"
                    min="0" max="100" 
                    class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                <div class="flex justify-between text-xs text-gray-500 mt-1">
                    <span>Dark</span>
                    <span>Bright</span>
                </div>
            </div>

            <!-- Control Buttons -->
            <div class="flex items-end gap-3">
                <button wire:click="startEffect" class="flex-1 px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition cursor-pointer">
                    START
                </button>
                <button wire:click="stopEffect" class="flex-1 px-6 py-3 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition cursor-pointer">
                    STOP
                </button>
            </div>
        </div>

        <div class="text-xs text-gray-500 bg-gray-50 p-3 rounded-lg border border-gray-200">
            <strong>Tip:</strong> Select decoder & channel first, then select an effect, adjust speed and brightness, and click START.
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <!-- LED Control Panel -->
        <div class="xl:col-span-2 bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold text-gray-900">LED Control</h3>
                <button 
                    wire:click="toggleLed" 
                    class="px-5 py-2 rounded-lg text-sm font-medium text-white transition cursor-pointer <?php echo e($ledOn ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-400 hover:bg-gray-500'); ?>">
                    <?php echo e($ledOn ? 'ON' : 'OFF'); ?>

                </button>
            </div>

            <!-- Color Preview & RGB Controls -->
            <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                <!-- Color Preview (Compact) -->
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-2">Preview</label>
                    <div class="aspect-square rounded-lg border-2 border-gray-300" style="background-color: rgb(<?php echo e($red); ?>, <?php echo e($green); ?>, <?php echo e($blue); ?>);"></div>
                    <div class="mt-3 grid grid-cols-3 gap-2 text-center">
                        <div class="px-2 py-1.5 bg-gray-50 border border-gray-300 rounded">
                            <p class="text-xs text-gray-500">R</p>
                            <p class="text-sm font-mono font-semibold text-gray-900"><?php echo e($red); ?></p>
                        </div>
                        <div class="px-2 py-1.5 bg-gray-50 border border-gray-300 rounded">
                            <p class="text-xs text-gray-500">G</p>
                            <p class="text-sm font-mono font-semibold text-gray-900"><?php echo e($green); ?></p>
                        </div>
                        <div class="px-2 py-1.5 bg-gray-50 border border-gray-300 rounded">
                            <p class="text-xs text-gray-500">B</p>
                            <p class="text-sm font-mono font-semibold text-gray-900"><?php echo e($blue); ?></p>
                        </div>
                    </div>
                </div>

                <!-- RGB Sliders (Compact) -->
                <div class="md:col-span-3 space-y-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Red</span>
                            <span class="font-mono text-sm text-gray-900"><?php echo e($red); ?></span>
                        </label>
                        <input type="range" wire:model.live="red" wire:change="updateLed" min="0" max="255" class="w-full h-1.5 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Green</span>
                            <span class="font-mono text-sm text-gray-900"><?php echo e($green); ?></span>
                        </label>
                        <input type="range" wire:model.live="green" wire:change="updateLed" min="0" max="255" class="w-full h-1.5 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>

                    <div>
                        <label class="block text-xs font-medium text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Blue</span>
                            <span class="font-mono text-sm text-gray-900"><?php echo e($blue); ?></span>
                        </label>
                        <input type="range" wire:model.live="blue" wire:change="updateLed" min="0" max="255" class="w-full h-1.5 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>

                    <div class="pt-2 border-t border-gray-200">
                        <label class="block text-xs font-medium text-gray-700 mb-1.5 flex items-center justify-between">
                            <span>Brightness</span>
                            <span class="font-mono text-sm text-gray-900"><?php echo e($brightness); ?>%</span>
                        </label>
                        <input type="range" wire:model.live="brightness" wire:change="updateLed" min="0" max="100" class="w-full h-1.5 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>
                </div>
            </div>

            <!-- Quick Presets (Compact Grid) -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide mb-3">Quick Presets</label>
                <div class="grid grid-cols-9 gap-2">
                    <button wire:click="setQuickColor(255, 0, 0)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(255, 0, 0);" title="Red"></button>
                    <button wire:click="setQuickColor(0, 255, 0)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(0, 255, 0);" title="Green"></button>
                    <button wire:click="setQuickColor(0, 0, 255)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(0, 0, 255);" title="Blue"></button>
                    <button wire:click="setQuickColor(255, 255, 0)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(255, 255, 0);" title="Yellow"></button>
                    <button wire:click="setQuickColor(255, 0, 255)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(255, 255, 255);" title="Magenta"></button>
                    <button wire:click="setQuickColor(0, 255, 255)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(0, 255, 255);" title="Cyan"></button>
                    <button wire:click="setQuickColor(255, 165, 0)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(255, 165, 0);" title="Orange"></button>
                    <button wire:click="setQuickColor(128, 0, 128)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(128, 0, 128);" title="Purple"></button>
                    <button wire:click="setQuickColor(255, 255, 255)" class="aspect-square rounded border-2 border-gray-300 hover:border-blue-600 hover:scale-110 transition cursor-pointer" style="background-color: rgb(255, 255, 255);" title="White"></button>
                </div>
            </div>
        </div>

        <!-- Pump Control Panel (Compact Vertical List) -->
        <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Pump Control</h3>
            
            <div class="space-y-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 3; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="p-4 bg-gray-50 rounded-lg border border-gray-300">
                    <div class="flex items-center justify-between mb-3">
                        <span class="text-sm font-semibold text-gray-900">Pump <?php echo e($i); ?></span>
                        <button 
                            wire:click="$toggle('pump<?php echo e($i); ?>On')" 
                            wire:click="updatePump<?php echo e($i); ?>"
                            class="px-3 py-1 rounded text-xs font-medium text-white transition cursor-pointer <?php echo e(${'pump' . $i . 'On'} ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-400 hover:bg-gray-500'); ?>">
                            <?php echo e(${'pump' . $i . 'On'} ? 'ON' : 'OFF'); ?>

                        </button>
                    </div>
                    
                    <div class="mb-3">
                        <div class="relative w-full h-2 bg-gray-200 rounded-full overflow-hidden border border-gray-300">
                            <div class="absolute inset-y-0 left-0 bg-blue-600 rounded-full transition-all" style="width: <?php echo e(${'pump' . $i . 'Speed'}); ?>%"></div>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-xs font-medium text-gray-600 mb-1.5">
                            Speed: <span class="font-mono text-gray-900"><?php echo e(${'pump' . $i . 'Speed'}); ?>%</span>
                        </label>
                        <input type="range" wire:model.live="pump<?php echo e($i); ?>Speed" wire:change="updatePump<?php echo e($i); ?>" min="0" max="100" class="w-full h-1.5 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\manual-control.blade.php ENDPATH**/ ?>