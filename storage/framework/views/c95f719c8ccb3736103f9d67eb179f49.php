<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">🔧 Decoder Management</h1>
        <p class="text-gray-600 mt-2">Configure decoders, channels, and test effects</p>
    </div>

    <!-- Flash Message -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('message')): ?>
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            <?php echo e(session('message')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('error')): ?>
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Tab Navigation -->
    <div class="mb-6 border-b border-gray-200">
        <nav class="flex space-x-4">
            <button wire:click="switchTab('decoders')" 
                    class="px-4 py-2 font-medium transition <?php echo e($activeTab === 'decoders' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900'); ?>">
                📦 Decoders & Channels
            </button>
            <button wire:click="switchTab('effects')" 
                    class="px-4 py-2 font-medium transition <?php echo e($activeTab === 'effects' ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-600 hover:text-gray-900'); ?>">
                ✨ Test Effects
            </button>
        </nav>
    </div>

    <!-- Tab Content -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeTab === 'decoders'): ?>
        <!-- DECODERS TAB (existing content) -->
        <div>
            <!-- Add Decoder Button -->
            <div class="mb-6">
                <button wire:click="openAddDecoderModal" 
                        class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-lg transition">
                    ➕ Add New Decoder
                </button>
            </div>

    <!-- Decoders List -->
    <div class="space-y-4">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $decoders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decoder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <!-- Decoder Box -->
            <div class="bg-white rounded-lg shadow-md border border-gray-200 overflow-hidden">
                <div class="p-5">
                    <!-- Decoder Header -->
                    <div class="flex items-start justify-between mb-3">
                        <div class="flex-1">
                            <h3 class="text-lg font-bold text-blue-600 mb-2">Decoder <?php echo e($decoder->id); ?></h3>
                            <div class="space-y-1">
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-gray-500 w-24">Nama:</span>
                                    <span class="text-sm text-gray-900 font-semibold"><?php echo e($decoder->name); ?></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-gray-500 w-24">Keterangan:</span>
                                    <span class="text-sm text-gray-700"><?php echo e($decoder->description ?: '-'); ?></span>
                                </div>
                                <div class="flex items-center">
                                    <span class="text-sm font-medium text-gray-500 w-24">DMX Start:</span>
                                    <span class="text-sm font-mono text-gray-900"><?php echo e($decoder->dmx_start_address); ?></span>
                                </div>
                            </div>
                        </div>

                        <!-- Decoder Actions -->
                        <div class="flex flex-col space-y-2 ml-4">
                            <button wire:click="toggleChannels(<?php echo e($decoder->id); ?>)" 
                                    class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-medium transition text-sm whitespace-nowrap">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($decoder->id, $expandedDecoders)): ?>
                                    📋 Channels ▲
                                <?php else: ?>
                                    📋 Channels ▼
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </button>
                            <a href="/choreography-editor?decoder_id=<?php echo e($decoder->id); ?>&no_audio=1" 
                               class="px-4 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition text-sm text-center">
                                🎬 Create Show
                            </a>
                            <button wire:click="openEditDecoderModal(<?php echo e($decoder->id); ?>)" 
                                    class="px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white rounded-lg font-medium transition text-sm">
                                ✏️ Edit
                            </button>
                            <button wire:click="deleteDecoder(<?php echo e($decoder->id); ?>)" 
                                    onclick="return confirm('Delete this decoder and all its channels?')"
                                    class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-medium transition text-sm">
                                🗑️ Delete
                            </button>
                        </div>
                    </div>

                    <!-- Channels Section (Collapsible) -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(in_array($decoder->id, $expandedDecoders)): ?>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <!-- Add Channel Button -->
                            <div class="mb-3">
                                <button wire:click="openAddChannelModal(<?php echo e($decoder->id); ?>)"
                                        class="px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-medium transition text-sm">
                                    ➕ Add Channel
                                </button>
                            </div>

                            <!-- Channels List -->
                            <div class="space-y-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_2 = true; $__currentLoopData = $decoder->channels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <!-- Channel Box -->
                                    <div class="bg-gray-50 border border-gray-300 rounded-lg p-4">
                                        <div class="flex items-start justify-between">
                                            <div class="flex-1">
                                                <h4 class="text-sm font-bold text-gray-900 mb-2">Channel <?php echo e($channel->channel_number); ?></h4>
                                                <div class="space-y-1">
                                                    <div class="flex items-center">
                                                        <span class="text-xs font-medium text-gray-500 w-20">Nama:</span>
                                                        <span class="text-xs text-gray-900"><?php echo e($channel->name ?: '-'); ?></span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <span class="text-xs font-medium text-gray-500 w-20">Type:</span>
                                                        <span class="px-2 py-0.5 rounded text-xs font-semibold
                                                            <?php echo e($channel->type === 'pump' ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700'); ?>">
                                                            <?php echo e($channel->type === 'pump' ? '💧 Pump' : '💡 Lamp'); ?>

                                                        </span>
                                                    </div>
                                                    <div class="flex items-center">
                                                        <span class="text-xs font-medium text-gray-500 w-20">Keterangan:</span>
                                                        <span class="text-xs text-gray-700"><?php echo e($channel->description ?: '-'); ?></span>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Channel Actions -->
                                            <div class="flex space-x-2 ml-4">
                                                <button wire:click="openEditChannelModal(<?php echo e($channel->id); ?>)"
                                                        class="px-3 py-1.5 bg-yellow-500 hover:bg-yellow-600 text-white text-xs rounded transition">
                                                    ✏️ Edit
                                                </button>
                                                <button wire:click="deleteChannel(<?php echo e($channel->id); ?>)"
                                                        onclick="return confirm('Delete this channel?')"
                                                        class="px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs rounded transition">
                                                    🗑️ Delete
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                    <div class="text-center py-6 text-gray-500 text-sm">
                                        No channels yet. Click "Add Channel" to create one.
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            <div class="bg-white rounded-lg shadow-md border border-gray-200 p-8 text-center">
                <div class="text-gray-400 text-6xl mb-4">📦</div>
                <p class="text-gray-600 text-lg">No decoders yet. Click "Add New Decoder" to get started!</p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
    </div>
    <?php else: ?>
        <!-- EFFECTS TAB (new content) -->
        <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">✨ Test ESP32 Effects (Live)</h2>
            <p class="text-sm text-gray-600 mb-6">Select a decoder & channel, then play built-in effects directly to ESP32 (no show save).</p>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Left: Controls -->
                <div class="space-y-4">
                    <!-- Decoder Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Decoder</label>
                        <select wire:model.live="effectDecoderId" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                            <option value="">-- Choose Decoder --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $decoders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $decoder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($decoder->id); ?>">Decoder <?php echo e($decoder->id); ?> - <?php echo e($decoder->name); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </select>
                    </div>

                    <!-- Channel Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Channel</label>
                        <select wire:model="effectChannelId" 
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                <?php echo e(!$effectDecoderId ? 'disabled' : ''); ?>>
                            <option value="">-- Choose Channel --</option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($effectDecoderId): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->getChannelsForDecoder(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $channel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($channel->id); ?>">
                                        Channel <?php echo e($channel->channel_number); ?> 
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($channel->name): ?> - <?php echo e($channel->name); ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        (<?php echo e($channel->type); ?>)
                                    </option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>

                    <!-- Effect Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Select Effect</label>
                        <div class="grid grid-cols-3 gap-2">
                            <?php
                                $effects = [
                                    1 => ['name' => 'Rainbow', 'color' => 'from-red-500 via-yellow-500 to-blue-500'],
                                    2 => ['name' => 'Strobe', 'color' => 'from-gray-700 to-gray-900'],
                                    3 => ['name' => 'Fade', 'color' => 'from-indigo-500 to-purple-600'],
                                    4 => ['name' => 'Chase', 'color' => 'from-emerald-500 to-green-600'],
                                    5 => ['name' => 'Blink', 'color' => 'from-amber-500 to-orange-600'],
                                    6 => ['name' => 'Wave', 'color' => 'from-blue-500 to-cyan-600'],
                                    7 => ['name' => 'Fire', 'color' => 'from-red-600 to-orange-600'],
                                    8 => ['name' => 'Ocean', 'color' => 'from-cyan-500 to-blue-600'],
                                    9 => ['name' => 'Police', 'color' => 'from-red-600 via-white to-blue-600'],
                                ];
                            ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $effects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $id => $effect): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <button wire:click="$set('effectId', <?php echo e($id); ?>)" 
                                        class="px-3 py-2 rounded-lg text-white text-sm font-medium transition
                                        <?php echo e($effectId == $id ? 'ring-4 ring-blue-400 bg-gradient-to-r ' . $effect['color'] : 'bg-gray-400 hover:bg-gray-500'); ?>">
                                    <?php echo e($effect['name']); ?>

                                </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>

                    <!-- Speed Control -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Speed: <?php echo e($effectSpeed); ?>%</label>
                        <input type="range" wire:model.live="effectSpeed" min="1" max="100" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>

                    <!-- Brightness Control -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Brightness: <?php echo e($effectBrightness); ?>%</label>
                        <input type="range" wire:model.live="effectBrightness" min="0" max="100" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex space-x-3 pt-4">
                        <button wire:click="playEffect" 
                                class="flex-1 px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold shadow-lg transition">
                            ▶️ Play Effect
                        </button>
                        <button wire:click="stopEffect" 
                                class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold shadow-lg transition">
                            ⏹️ Stop
                        </button>
                    </div>
                </div>

                <!-- Right: Info -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-6 border border-blue-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-3">ℹ️ Quick Info</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span class="text-gray-700"><strong>MQTT Broker:</strong> <?php echo e(env('MQTT_HOST', 'localhost')); ?>:<?php echo e(env('MQTT_PORT', 1883)); ?></span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span class="text-gray-700"><strong>Communication:</strong> MQTT (no VPN needed for VPS deployment)</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span class="text-gray-700"><strong>Live Testing:</strong> Effects send directly to ESP32 without saving to database</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span class="text-gray-700"><strong>9 Built-in Effects:</strong> Rainbow, Strobe, Fade, Chase, Blink, Wave, Fire, Ocean, Police</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span class="text-gray-700"><strong>Speed:</strong> 1-100% (effect animation speed)</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-blue-600 mr-2">•</span>
                            <span class="text-gray-700"><strong>Brightness:</strong> 0-100% (LED intensity)</span>
                        </div>
                    </div>
                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($effectDecoderId && $effectChannelId): ?>
                        <div class="mt-4 p-3 bg-white rounded-lg border border-blue-300">
                            <p class="text-xs text-gray-600 mb-1">Current Selection:</p>
                            <p class="text-sm font-semibold text-gray-900">
                                Decoder <?php echo e($effectDecoderId); ?> → Channel <?php echo e($this->getChannelsForDecoder()->where('id', $effectChannelId)->first()?->channel_number); ?>

                            </p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Add/Edit Decoder Modal -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showAddDecoderModal || $showEditDecoderModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    <?php echo e($showAddDecoderModal ? '➕ Add New Decoder' : '✏️ Edit Decoder'); ?>

                </h3>

                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input type="text" wire:model="decoderName" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., Decoder Utama">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['decoderName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea wire:model="decoderDescription" rows="2"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                  placeholder="e.g., For stage lights"></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['decoderDescription'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- DMX Start Address -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">DMX Start Address</label>
                        <input type="number" wire:model="decoderDmxStart" min="1" max="512"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="1">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['decoderDmxStart'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <p class="text-xs text-gray-500 mt-1">Common values: 1, 25, 55, 145, 235...</p>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showAddDecoderModal): ?>
                    <!-- Channel Count (only for Add) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Channel Count</label>
                        <input type="number" wire:model="decoderChannelCount" min="1" max="30"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="30">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['decoderChannelCount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <p class="text-xs text-gray-500 mt-1">How many channels? (usually 24 or 30)</p>
                    </div>

                    <!-- Auto Create Channels Checkbox -->
                    <div class="flex items-center space-x-2">
                        <input type="checkbox" wire:model="autoCreateChannels" id="autoCreate" class="rounded text-blue-600">
                        <label for="autoCreate" class="text-sm text-gray-700 cursor-pointer">
                            ✨ Automatically create <?php echo e($decoderChannelCount ?? 30); ?> channels
                        </label>
                    </div>
                    <p class="text-xs text-gray-500">If checked, all channels will be created automatically. If not, add channels manually later.</p>
                    <?php else: ?>
                    <!-- Channel Count (Edit only - readonly display) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Channel Count</label>
                        <input type="number" wire:model="decoderChannelCount" min="1" max="30"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 bg-gray-50"
                               placeholder="30">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['decoderChannelCount'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <p class="text-xs text-gray-500 mt-1">Current channel count (will be saved to database)</p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Modal Actions -->
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="$set('showAddDecoderModal', false); $set('showEditDecoderModal', false)"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition">
                        Cancel
                    </button>
                    <button wire:click="<?php echo e($showAddDecoderModal ? 'saveDecoder' : 'updateDecoder'); ?>"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        <?php echo e($showAddDecoderModal ? 'Create Decoder' : 'Update Decoder'); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Edit Channel Modal -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showEditChannelModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    ✏️ Edit Channel <?php echo e($channelNumber); ?>

                </h3>

                <div class="space-y-4">
                    <!-- Channel Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Channel Name</label>
                        <input type="text" wire:model="channelName" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., Lampu Kiri, Pompa Utama">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['channelName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Channel Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Channel Type</label>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" wire:model="channelType" value="lamp" class="text-blue-600">
                                <span class="text-sm">💡 Lamp (RGB - 3 DMX channels)</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" wire:model="channelType" value="pump" class="text-blue-600">
                                <span class="text-sm">💧 Pump (Speed - 1 DMX channel)</span>
                            </label>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['channelType'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                        <textarea wire:model="channelDescription" rows="2"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                  placeholder="Additional notes..."></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['channelDescription'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="$set('showEditChannelModal', false)"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition">
                        Cancel
                    </button>
                    <button wire:click="updateChannel"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition">
                        Update Channel
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Add Channel Modal -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showAddChannelModal): ?>
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md p-6">
                <h3 class="text-xl font-bold text-gray-900 mb-4">
                    ➕ Add New Channel
                </h3>

                <div class="space-y-4">
                    <!-- Channel Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Channel Number (1-30)</label>
                        <input type="number" wire:model="channelNumber" min="1" max="30"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., 1, 10, 25">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['channelNumber'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Channel Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Channel Name (Optional)</label>
                        <input type="text" wire:model="channelName" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., Lampu Kiri, Pompa Utama">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['channelName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Channel Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Channel Type</label>
                        <div class="space-y-2">
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" wire:model="channelType" value="lamp" class="text-blue-600">
                                <span class="text-sm">💡 Lamp (RGB - 3 DMX channels)</span>
                            </label>
                            <label class="flex items-center space-x-2 cursor-pointer">
                                <input type="radio" wire:model="channelType" value="pump" class="text-blue-600">
                                <span class="text-sm">💧 Pump (Speed - 1 DMX channel)</span>
                            </label>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['channelType'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Description (Optional)</label>
                        <textarea wire:model="channelDescription" rows="2"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                  placeholder="Additional notes..."></textarea>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['channelDescription'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-500 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Modal Actions -->
                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="$set('showAddChannelModal', false)"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition">
                        Cancel
                    </button>
                    <button wire:click="saveChannel"
                            class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg transition">
                        Create Channel
                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\⚡decoder-management.blade.php ENDPATH**/ ?>