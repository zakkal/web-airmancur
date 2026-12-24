<div class="min-h-screen bg-slate-50">
    <div class="max-w-5xl mx-auto px-4 py-6 space-y-5">
        
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-md">
            <div class="px-6 py-5 flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold text-slate-800">
                            <?php echo e($showId ? 'Edit' : 'Create'); ?> Effect Show
                        </h1>
                        <p class="text-sm text-slate-500">Design timed effects without audio</p>
                    </div>
                </div>
                <a href="/show-decoder-config" wire:navigate 
                   class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-lg font-medium transition border border-slate-200">
                    ← Back
                </a>
            </div>
        </div>

        <!-- Flash Message -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('message')): ?>
            <div class="bg-emerald-50 border-l-2 border-emerald-500 px-4 py-3 rounded-lg shadow-sm">
                <p class="text-emerald-700 font-medium text-sm"><?php echo e(session('message')); ?></p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Show Info -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-cyan-500 to-blue-600">
                <h2 class="text-sm font-bold text-white uppercase tracking-wider">Show Information</h2>
            </div>
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-5">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Show Name *</label>
                        <input type="text" wire:model="name" 
                               class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 focus:bg-white transition"
                               placeholder="e.g., Rainbow Effect Show">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1.5 font-medium"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Duration (seconds) *</label>
                        <input type="number" wire:model="duration" min="1" max="600"
                               class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 focus:bg-white transition"
                               placeholder="60">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['duration'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1.5 font-medium"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-bold text-slate-700 mb-2">Description (Optional)</label>
                    <textarea wire:model="description" rows="2"
                              class="w-full px-4 py-3 text-sm bg-slate-50 border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-400 focus:border-cyan-400 focus:bg-white resize-none transition"
                              placeholder="Brief description of your show..."></textarea>
                </div>
            </div>
        </div>

        <!-- Timeline -->
        <div class="bg-white rounded-xl shadow-md overflow-hidden">
            <div class="px-6 py-4 bg-gradient-to-r from-cyan-500 to-blue-600 flex items-center justify-between">
                <h2 class="text-sm font-bold text-white uppercase tracking-wider">Timeline & Keyframes</h2>
                <button wire:click="openAddKeyframeModal" 
                        class="px-4 py-2 bg-white/20 hover:bg-white/30 backdrop-blur-sm text-white text-sm font-bold rounded-lg transition border border-white/30">
                    + Add Keyframe
                </button>
            </div>

            <div class="p-6">
                <!-- Timeline Bar -->
                <div class="mb-6">
                    <div class="flex justify-between text-xs font-medium text-slate-500 mb-3 font-mono">
                        <span class="px-2 py-1 bg-slate-100 rounded">0:00</span>
                        <span class="font-bold text-cyan-600 px-3 py-1 bg-cyan-50 rounded"><?php echo e(gmdate('i:s', $duration)); ?></span>
                        <span class="px-2 py-1 bg-slate-100 rounded"><?php echo e(gmdate('i:s', $duration)); ?></span>
                    </div>
                    <div class="relative h-14 bg-gradient-to-r from-slate-100 via-slate-50 to-slate-100 border border-slate-300 rounded-xl overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-r from-cyan-50/30 to-blue-50/30"></div>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $keyframes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $kf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $position = ($kf['timestamp'] / ($duration * 1000)) * 100;
                                $color = in_array($kf['type'], ['effect', 'effect_off']) ? 'bg-blue-500' : 'bg-emerald-500';
                            ?>
                            <div class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 group cursor-pointer z-10"
                                 style="left: <?php echo e($position); ?>%">
                                <div class="w-3.5 h-3.5 <?php echo e($color); ?> rounded-full border border-white shadow-lg group-hover:scale-125 transition-transform"></div>
                                <div class="absolute -top-9 left-1/2 -translate-x-1/2 hidden group-hover:block bg-slate-800 text-white text-xs px-2.5 py-1 rounded-md whitespace-nowrap font-mono shadow-lg">
                                    <?php echo e(gmdate('i:s', $kf['timestamp'] / 1000)); ?>

                                </div>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                </div>

                <!-- Keyframes List -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($keyframes) > 0): ?>
                    <div class="space-y-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $keyframes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $kf): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div class="border-l-2 <?php echo e(in_array($kf['type'], ['effect', 'effect_off']) ? 'border-blue-400 bg-gradient-to-r from-blue-50 to-transparent' : 'border-emerald-400 bg-gradient-to-r from-emerald-50 to-transparent'); ?> rounded-lg shadow-sm hover:shadow-md transition-shadow">
                            <div class="px-5 py-4 flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center gap-3 mb-2">
                                        <span class="px-3 py-1 <?php echo e(in_array($kf['type'], ['effect', 'effect_off']) ? 'bg-blue-500' : 'bg-emerald-500'); ?> text-white text-xs font-bold rounded-full shadow-sm">
                                            <?php echo e($kf['type'] === 'effect' ? 'EFFECT ON' : ($kf['type'] === 'effect_off' ? 'EFFECT OFF' : ($kf['type'] === 'pump' && isset($kf['data']['speed']) && $kf['data']['speed'] > 0 ? 'PUMP ON' : 'PUMP OFF'))); ?>

                                        </span>
                                        <span class="text-lg font-bold text-slate-800 font-mono">
                                            <?php echo e(gmdate('i:s', $kf['timestamp'] / 1000)); ?>

                                        </span>
                                    </div>
                                    
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($kf['type'] === 'effect'): ?>
                                        <p class="text-sm font-medium text-slate-700">
                                            Effect <?php echo e($kf['data']['effect'] ?? 'N/A'); ?> • Decoder <?php echo e($kf['data']['decoder'] ?? 1); ?> • Channel <?php echo e($kf['data']['channel'] ?? 1); ?>

                                        </p>
                                        <p class="text-xs text-slate-500 mt-1 font-medium">
                                            Speed: <?php echo e($kf['data']['speed'] ?? 50); ?>% • Brightness: <?php echo e($kf['data']['brightness'] ?? 100); ?>%
                                        </p>
                                    <?php elseif($kf['type'] === 'effect_off'): ?>
                                        <p class="text-sm font-medium text-slate-700">
                                            Turn OFF Decoder <?php echo e($kf['data']['decoder'] ?? 1); ?> • Channel <?php echo e($kf['data']['channel'] ?? 1); ?>

                                        </p>
                                    <?php elseif($kf['type'] === 'pump'): ?>
                                        <p class="text-sm font-medium text-slate-700">
                                            Pump Decoder <?php echo e($kf['data']['decoder'] ?? 1); ?> • Channel <?php echo e($kf['data']['channel'] ?? 1); ?> • Speed <?php echo e($kf['data']['speed'] ?? 0); ?>%
                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                                
                                <button wire:click="removeKeyframe(<?php echo e($index); ?>)"
                                        class="px-4 py-2 bg-red-50 hover:bg-red-100 text-red-600 rounded-lg text-sm font-bold transition shadow-sm hover:shadow">
                                    Remove
                                </button>
                            </div>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="text-center py-16 bg-slate-50 rounded-xl border border-dashed border-slate-300">
                        <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg class="w-8 h-8 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                        </div>
                        <p class="text-sm text-slate-500 font-medium">No keyframes yet</p>
                        <p class="text-xs text-slate-400 mt-1">Click "Add Keyframe" button above or click below</p>
                        <button wire:click="openAddKeyframeModal"
                                class="mt-4 px-6 py-2.5 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 text-white text-sm font-bold rounded-lg transition shadow-md">
                            + Add Keyframe (Effect or Pump)
                        </button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Save Button -->
        <div class="flex justify-end">
            <button wire:click="save" 
                    class="px-8 py-3.5 bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 text-white font-bold text-base rounded-lg transition shadow-lg hover:shadow-xl active:scale-95">
                💾 Save Show
            </button>
        </div>
    </div>

    <!-- Add Keyframe Modal -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($addKeyframeModal): ?>
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm flex items-center justify-center z-50 p-6" wire:click="closeAddKeyframeModal">
        <div class="bg-white rounded-xl w-full max-w-md max-h-[85vh] overflow-y-auto shadow-2xl" wire:click.stop>
            <div class="bg-gradient-to-r from-cyan-500 to-blue-600 px-6 py-4 rounded-t-xl">
                <h2 class="text-lg font-bold text-white">Add Keyframe</h2>
            </div>
            
            <div class="p-6 space-y-5">
                <!-- Time Range -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-2">START TIME</label>
                        <input type="text" 
                               wire:model="keyframeStartTime" 
                               x-data
                               x-on:blur="$wire.set('keyframeStartTime', $event.target.value.includes(':') ? ($event.target.value.split(':')[0] * 60 + parseInt($event.target.value.split(':')[1])) : $event.target.value)"
                               placeholder="00:20"
                               class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-mono">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['keyframeStartTime'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-2">END TIME</label>
                        <input type="text" 
                               wire:model="keyframeEndTime"
                               x-data
                               x-on:blur="$wire.set('keyframeEndTime', $event.target.value.includes(':') ? ($event.target.value.split(':')[0] * 60 + parseInt($event.target.value.split(':')[1])) : $event.target.value)"
                               placeholder="00:30"
                               class="w-full px-3 py-2.5 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-cyan-500 focus:border-cyan-500 font-mono">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['keyframeEndTime'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                
                <!-- Type Selection -->
                <div>
                    <label class="block text-xs font-bold text-slate-600 mb-2">TYPE</label>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" wire:click="$set('keyframeType', 'effect')"
                                class="px-4 py-3 text-sm border font-bold rounded-lg transition <?php echo e($keyframeType === 'effect' ? 'border-blue-500 bg-blue-500 text-white shadow-md' : 'border-slate-300 bg-white text-slate-600 hover:border-blue-300'); ?>">
                            Effect
                        </button>
                        <button type="button" wire:click="$set('keyframeType', 'pump')"
                                class="px-4 py-3 text-sm border font-bold rounded-lg transition <?php echo e($keyframeType === 'pump' ? 'border-emerald-500 bg-emerald-500 text-white shadow-md' : 'border-slate-300 bg-white text-slate-600 hover:border-emerald-300'); ?>">
                            Pump
                        </button>
                    </div>
                </div>

                <!-- Effect Settings -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keyframeType === 'effect'): ?>
                    <div class="space-y-4 p-5 bg-blue-50 border border-blue-200 rounded-lg">
                        <h3 class="text-sm font-bold text-slate-700">Effect Settings</h3>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Decoder</label>
                                <select wire:model.live="effectDecoderId" 
                                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-400">
                                    <option value="">Select</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $decoders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decoder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($decoder->id); ?>">Decoder <?php echo e($decoder->id); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['effectDecoderId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Channel</label>
                                <select wire:model="effectChannelId" 
                                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-400"
                                        <?php echo e(!$effectDecoderId ? 'disabled' : ''); ?>>
                                    <option value="">Select</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($effectDecoderId): ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->getChannelsForDecoder($effectDecoderId); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($channel->id); ?>">Ch <?php echo e($channel->channel_number); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['effectChannelId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Effect</label>
                            <select wire:model="effectId" 
                                    class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-blue-400">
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
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Speed: <?php echo e($effectSpeed); ?>%</label>
                                <input type="range" wire:model.live="effectSpeed" min="1" max="100" 
                                       class="w-full accent-blue-500">
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Brightness: <?php echo e($effectBrightness); ?>%</label>
                                <input type="range" wire:model.live="effectBrightness" min="0" max="100" 
                                       class="w-full accent-blue-500">
                            </div>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <!-- Pump Settings -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keyframeType === 'pump'): ?>
                    <div class="space-y-4 p-5 bg-emerald-50 border border-emerald-200 rounded-lg">
                        <h3 class="text-sm font-bold text-slate-700">Pump Settings</h3>
                        
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Decoder</label>
                                <select wire:model.live="pumpDecoderId" 
                                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-400">
                                    <option value="">Select</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $decoders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decoder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($decoder->id); ?>">Decoder <?php echo e($decoder->id); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['pumpDecoderId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                            
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">Channel</label>
                                <select wire:model="pumpChannelId" 
                                        class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg focus:ring-2 focus:ring-emerald-400"
                                        <?php echo e(!$pumpDecoderId ? 'disabled' : ''); ?>>
                                    <option value="">Select</option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pumpDecoderId): ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->getChannelsForDecoder($pumpDecoderId); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                            <option value="<?php echo e($channel->id); ?>">Ch <?php echo e($channel->channel_number); ?></option>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </select>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['pumpChannelId'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="text-red-600 text-xs mt-1"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1.5">Speed: <?php echo e($pumpSpeed); ?>%</label>
                            <input type="range" wire:model.live="pumpSpeed" min="0" max="100" 
                                   class="w-full accent-emerald-500">
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            
            <div class="bg-slate-50 px-6 py-4 rounded-b-xl flex gap-3">
                <button wire:click="closeAddKeyframeModal" 
                        class="flex-1 px-4 py-2.5 text-sm bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 rounded-lg font-semibold transition">
                    Cancel
                </button>
                <button wire:click="addKeyframe" 
                        class="flex-1 px-4 py-2.5 text-sm bg-gradient-to-r from-cyan-500 to-blue-600 hover:from-cyan-600 hover:to-blue-700 text-white rounded-lg font-semibold transition shadow-md">
                    Add Keyframe
                </button>
            </div>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\⚡show-decoder-editor.blade.php ENDPATH**/ ?>