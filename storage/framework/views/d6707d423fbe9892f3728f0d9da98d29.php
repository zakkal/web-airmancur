<div>
<div class="min-h-screen bg-gray-50 p-6">
    <!-- Header - Simple & Clean -->
    <div class="mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Channel Configuration</h1>
                <p class="text-sm text-gray-500 mt-1">Manage DMX channel mapping for decoders and devices</p>
            </div>
            <button wire:click="openAddModal" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition flex items-center space-x-2 cursor-pointer">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Add Channel</span>
            </button>
        </div>
    </div>

    <!-- Decoder Status Cards - With Images -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-5">
        <!-- Decoder 1 -->
        <div class="bg-white rounded-lg overflow-hidden border border-gray-200 hover:border-gray-300 transition hover:shadow-md">
            <div class="flex">
                <!-- Image -->
                <div class="w-20 h-20 flex-shrink-0 bg-gray-100">
                    <img src="<?php echo e(asset('image/decoder-cctv-1.webp')); ?>" alt="Decoder 1" class="w-full h-full object-cover">
                </div>
                
                <!-- Content -->
                <div class="flex-1 p-3 flex flex-col justify-center">
                    <div class="flex items-center space-x-2 mb-1.5">
                        <h3 class="text-sm font-bold text-gray-800">Decoder 1</h3>
                        <span class="px-1.5 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded">Online</span>
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-xs text-gray-600"><span class="font-semibold">Type:</span> DIP Switch</p>
                        <p class="text-xs text-gray-600"><span class="font-semibold">Address:</span> 001 • <span class="font-semibold">CH:</span> 1-4 • <span class="font-semibold">Used:</span> <?php echo e($lights->where('dmx_start_address', '<=', 4)->sum('channel_count')); ?>/4</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Decoder 2 -->
        <div class="bg-white rounded-lg overflow-hidden border border-gray-200 hover:border-gray-300 transition hover:shadow-md">
            <div class="flex">
                <!-- Image -->
                <div class="w-20 h-20 flex-shrink-0 bg-gray-100">
                    <img src="<?php echo e(asset('image/decoder-cctv-1.webp')); ?>" alt="Decoder 2" class="w-full h-full object-cover">
                </div>
                
                <!-- Content -->
                <div class="flex-1 p-3 flex flex-col justify-center">
                    <div class="flex items-center space-x-2 mb-1.5">
                        <h3 class="text-sm font-bold text-gray-800">Decoder 2</h3>
                        <span class="px-1.5 py-0.5 bg-green-100 text-green-700 text-xs font-semibold rounded">Online</span>
                    </div>
                    <div class="space-y-0.5">
                        <p class="text-xs text-gray-600"><span class="font-semibold">Type:</span> Digital</p>
                        <p class="text-xs text-gray-600"><span class="font-semibold">Address:</span> 005 • <span class="font-semibold">CH:</span> 5-28 • <span class="font-semibold">Used:</span> <?php echo e($lights->where('dmx_start_address', '>=', 5)->where('dmx_start_address', '<=', 28)->sum('channel_count')); ?>/24</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Layout: 3 Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Left: Channel List (2 columns) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg border border-gray-200">
                <!-- Header -->
                <div class="border-b border-gray-200 px-4 py-3">
                    <h3 class="text-sm font-semibold text-gray-800">Channel List</h3>
                </div>

                <!-- Search & Filters - Always visible -->
                <div class="p-4 bg-gray-50 border-b border-gray-200">
                    <div class="space-y-3">
                        <!-- Search Box - Full Width, Prominent -->
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <input 
                                type="text" 
                                wire:model.live.debounce.300ms="search" 
                                placeholder="Search by name, channel number, or DMX address..." 
                                class="w-full pl-11 pr-10 py-3 text-sm border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition bg-white"
                            >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                                <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        
                        <!-- Filters Row -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-2.5">
                            <select wire:model.live="filterDecoder" class="px-3 py-2.5 text-sm border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                <option value="">🎛️ All Decoders</option>
                                <option value="decoder1">📟 Decoder 1 (CH 1-4)</option>
                                <option value="decoder2">📟 Decoder 2 (CH 5-28)</option>
                            </select>
                            <select wire:model.live="filterType" class="px-3 py-2.5 text-sm border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                <option value="">🎨 All Types</option>
                                <option value="RGB">🌈 RGB Lights</option>
                            </select>
                            <select wire:model.live="filterStatus" class="px-3 py-2.5 text-sm border-2 border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 bg-white">
                                <option value="">💡 All Status</option>
                                <option value="active">✅ Active Only</option>
                                <option value="unused">⚪ Unused Only</option>
                            </select>
                        </div>

                        <!-- Active Filters Display -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search || $filterDecoder || $filterType || $filterStatus): ?>
                            <div class="flex flex-wrap items-center gap-2 pt-1">
                                <span class="text-xs font-semibold text-gray-600">Active Filters:</span>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">
                                        🔍 "<?php echo e(Str::limit($search, 20)); ?>"
                                        <button wire:click="$set('search', '')" class="ml-1.5 hover:text-blue-900 font-bold">×</button>
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filterDecoder): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 bg-purple-100 text-purple-700 text-xs font-medium rounded-full">
                                        <?php echo e($filterDecoder === 'decoder1' ? '📟 Decoder 1' : '📟 Decoder 2'); ?>

                                        <button wire:click="$set('filterDecoder', '')" class="ml-1.5 hover:text-purple-900 font-bold">×</button>
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filterType): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 bg-green-100 text-green-700 text-xs font-medium rounded-full">
                                        🌈 <?php echo e($filterType); ?>

                                        <button wire:click="$set('filterType', '')" class="ml-1.5 hover:text-green-900 font-bold">×</button>
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($filterStatus): ?>
                                    <span class="inline-flex items-center px-2.5 py-1 bg-orange-100 text-orange-700 text-xs font-medium rounded-full">
                                        <?php echo e($filterStatus === 'active' ? '✅ Active' : '⚪ Unused'); ?>

                                        <button wire:click="$set('filterStatus', '')" class="ml-1.5 hover:text-orange-900 font-bold">×</button>
                                    </span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <button wire:click="clearFilters" class="text-xs text-red-600 hover:text-red-800 hover:underline font-semibold ml-1">
                                    Clear All
                                </button>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Results Count -->
                        <div class="flex items-center justify-between text-xs pt-1 border-t border-gray-200">
                            <span class="text-gray-600">
                                <span class="font-bold text-gray-800"><?php echo e($lights->count()); ?></span> channel(s) found
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search || $filterDecoder || $filterType || $filterStatus): ?>
                                    <span class="text-blue-600">• Filtered</span>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </div>
                    </div>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lights->isEmpty()): ?>
                    <!-- Empty State - Center Large Icon -->
                    <div class="py-24 text-center">
                        <div class="w-24 h-24 bg-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search || $filterDecoder || $filterType || $filterStatus): ?>
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            <?php else: ?>
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"></path>
                                </svg>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($search || $filterDecoder || $filterType || $filterStatus): ?>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">No Channels Found</h3>
                            <p class="text-sm text-gray-500 mb-4">Try adjusting your search or filters</p>
                            <button wire:click="clearFilters" class="px-4 py-2 bg-blue-600 text-white rounded-lg text-sm font-medium hover:bg-blue-700">
                                Clear All Filters
                            </button>
                        <?php else: ?>
                            <h3 class="text-lg font-semibold text-gray-800 mb-1">Belum Ada Channel</h3>
                            <p class="text-sm text-gray-500">Klik tombol "Add Channel" untuk memulai konfigurasi</p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                <?php else: ?>

                    <!-- Table -->
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50 border-b border-gray-200">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">CH</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Name</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Decoder</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Type</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Min</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Max</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Default</th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wide">Status</th>
                                    <th class="px-4 py-3 text-center text-xs font-semibold text-gray-600 uppercase tracking-wide">Action</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $light): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3">
                                            <span class="text-sm font-bold text-gray-800"><?php echo e(str_pad($light->position, 3, '0', STR_PAD_LEFT)); ?></span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="text-sm font-medium text-gray-700 flex items-center space-x-2">
                                                <span><?php echo e($light->name); ?></span>
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($light->saved_color): ?>
                                                    <div class="w-4 h-4 rounded border border-gray-300 shadow-sm" style="background-color: <?php echo e($light->saved_color); ?>;" title="Saved Color: <?php echo e($light->saved_color); ?>"></div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="text-sm text-gray-600">Decoder <?php echo e($light->dmx_start_address <= 4 ? '1' : '2'); ?></span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="px-2 py-0.5 text-xs font-semibold rounded bg-blue-100 text-blue-700">
                                                RGB
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-600">0</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">255</td>
                                        <td class="px-4 py-3 text-sm text-gray-600">0</td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center space-x-1.5">
                                                <div class="w-1.5 h-1.5 rounded-full <?php echo e($light->is_active ? 'bg-green-500' : 'bg-gray-300'); ?>"></div>
                                                <span class="text-xs font-medium <?php echo e($light->is_active ? 'text-green-600' : 'text-gray-400'); ?>">
                                                    <?php echo e($light->is_active ? 'Active' : 'Unused'); ?>

                                                </span>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">
                                            <div class="flex items-center justify-center space-x-1">
                                                <button wire:click="openEditModal(<?php echo e($light->id); ?>)" class="p-1.5 bg-blue-500 hover:bg-blue-600 text-white rounded transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                                    </svg>
                                                </button>
                                                <button wire:click="deleteLight(<?php echo e($light->id); ?>)" wire:confirm="Delete this channel?" class="p-1.5 bg-red-500 hover:bg-red-600 text-white rounded transition cursor-pointer">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="px-4 py-3 border-t border-gray-200 flex items-center justify-between bg-gray-50">
                        <div class="text-xs text-gray-600">
                            Showing 1 to <?php echo e($lights->count()); ?> of <?php echo e($lights->count()); ?> channels
                        </div>
                        <div class="flex items-center space-x-1">
                            <button class="p-1.5 rounded hover:bg-gray-200 transition">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button class="px-3 py-1 bg-blue-600 text-white rounded text-xs font-semibold">1</button>
                            <button class="px-3 py-1 hover:bg-gray-200 rounded text-xs font-semibold text-gray-700">2</button>
                            <button class="p-1.5 rounded hover:bg-gray-200 transition">
                                <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <!-- Right: Channel Control (1 column) -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg border border-gray-200 p-5 sticky top-6">
                <h3 class="text-base font-bold text-gray-800 mb-5 pb-3 border-b border-gray-200">Channel Control</h3>

                <div class="space-y-4">
                    <!-- Decoder Selection -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">Decoder</label>
                        <select class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option>Decoder 1 (001 - 004)</option>
                            <option>Decoder 2 (005 - 028)</option>
                        </select>
                    </div>

                    <!-- Channel Selection -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">Channel</label>
                        <select wire:model.live="selectedLightId" wire:change="selectLight($event.target.value)" class="w-full px-3 py-2 text-sm border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $lights; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $light): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <option value="<?php echo e($light->id); ?>"><?php echo e(str_pad($light->position, 3, '0', STR_PAD_LEFT)); ?> - <?php echo e($light->name); ?></option>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                <option>No channels available</option>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </select>
                    </div>

                    <?php
                        $selectedLight = $lights->firstWhere('id', $selectedLightId);
                    ?>

                    <!-- Name Display -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">Name</label>
                        <div class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 font-medium">
                            <?php echo e($selectedLight->name ?? 'N/A'); ?>

                        </div>
                    </div>

                    <!-- Type Display -->
                    <div>
                        <label class="block text-xs font-semibold text-gray-700 mb-2">Type</label>
                        <div class="px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm text-gray-700 font-medium">
                            RGB (3 Channels)
                        </div>
                    </div>

                    <!-- Min/Max/Default -->
                    <div class="grid grid-cols-3 gap-2.5">
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Min</label>
                            <div class="px-2 py-1.5 bg-gray-50 border border-gray-200 rounded text-xs text-center font-bold text-gray-700">0</div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Max</label>
                            <div class="px-2 py-1.5 bg-gray-50 border border-gray-200 rounded text-xs text-center font-bold text-gray-700">255</div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-gray-600 mb-1.5">Default</label>
                            <div class="px-2 py-1.5 bg-gray-50 border border-gray-200 rounded text-xs text-center font-bold text-gray-700">0</div>
                        </div>
                    </div>

                    <!-- Test Control Slider - 3 RGB Sliders -->
                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Test Control</label>
                        
                        <!-- Red Slider -->
                        <div class="mb-3">
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                                    <span class="text-xs font-semibold text-gray-700">Red</span>
                                </div>
                                <span class="text-xs font-bold text-gray-800"><?php echo e($testR); ?></span>
                            </div>
                            <input type="range" wire:model.live="testR" wire:change="updatePreview" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" style="accent-color: #ef4444;" min="0" max="255">
                        </div>

                        <!-- Green Slider -->
                        <div class="mb-3">
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 bg-green-500 rounded-full"></div>
                                    <span class="text-xs font-semibold text-gray-700">Green</span>
                                </div>
                                <span class="text-xs font-bold text-gray-800"><?php echo e($testG); ?></span>
                            </div>
                            <input type="range" wire:model.live="testG" wire:change="updatePreview" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" style="accent-color: #22c55e;" min="0" max="255">
                        </div>

                        <!-- Blue Slider -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                    <span class="text-xs font-semibold text-gray-700">Blue</span>
                                </div>
                                <span class="text-xs font-bold text-gray-800"><?php echo e($testB); ?></span>
                            </div>
                            <input type="range" wire:model.live="testB" wire:change="updatePreview" class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer" style="accent-color: #3b82f6;" min="0" max="255">
                        </div>
                    </div>

                    <!-- Effect Controls -->
                    <div class="p-4 bg-gradient-to-br from-amber-50 to-orange-50 rounded-lg border border-amber-200">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Effect Settings</label>
                        
                        <!-- Effect Speed -->
                        <div class="mb-3">
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                    </svg>
                                    <span class="text-xs font-semibold text-gray-700">Effect Speed</span>
                                </div>
                                <span class="text-xs font-bold text-orange-600" id="speed-value">5/10</span>
                            </div>
                            <input type="range" id="speed-slider" class="w-full h-2.5 bg-gray-300 rounded-lg appearance-none cursor-pointer range-slider" style="accent-color: #f97316;" min="1" max="10" step="1" value="5" oninput="updateSpeedDisplay(this.value)">
                            <div class="flex justify-between mt-1 text-xs text-gray-500">
                                <span>Slow</span>
                                <span>Fast</span>
                            </div>
                        </div>

                        <!-- Brightness/Redupan -->
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-4 h-4 text-yellow-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                    </svg>
                                    <span class="text-xs font-semibold text-gray-700">Brightness</span>
                                </div>
                                <span class="text-xs font-bold text-yellow-600" id="brightness-value">100%</span>
                            </div>
                            <input type="range" id="brightness-slider" class="w-full h-2.5 bg-gray-300 rounded-lg appearance-none cursor-pointer range-slider" style="accent-color: #eab308;" min="0" max="100" step="1" value="100" oninput="console.log('Brightness changed:', this.value); document.getElementById('brightness-value').textContent = this.value + '%'; window.Livewire.find('<?php echo e($_instance->getId()); ?>').set('brightness', parseInt(this.value)); window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('updatePreview')">
                            <div class="flex justify-between mt-1 text-xs text-gray-500">
                                <span>Redup</span>
                                <span>Terang</span>
                            </div>
                        </div>
                    </div>
                    
                    <style>
                        /* Custom Range Slider Styling */
                        .range-slider {
                            position: relative;
                            z-index: 10;
                            pointer-events: auto !important;
                        }
                        
                        .range-slider::-webkit-slider-thumb {
                            -webkit-appearance: none;
                            appearance: none;
                            width: 20px;
                            height: 20px;
                            border-radius: 50%;
                            background: #f97316;
                            cursor: pointer;
                            border: 3px solid white;
                            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                            pointer-events: auto;
                        }
                        
                        .range-slider::-moz-range-thumb {
                            width: 20px;
                            height: 20px;
                            border-radius: 50%;
                            background: #f97316;
                            cursor: pointer;
                            border: 3px solid white;
                            box-shadow: 0 2px 4px rgba(0,0,0,0.2);
                            pointer-events: auto;
                        }
                        
                        .range-slider::-webkit-slider-runnable-track {
                            width: 100%;
                            height: 10px;
                            cursor: pointer;
                            background: #d1d5db;
                            border-radius: 5px;
                        }
                        
                        .range-slider::-moz-range-track {
                            width: 100%;
                            height: 10px;
                            cursor: pointer;
                            background: #d1d5db;
                            border-radius: 5px;
                        }
                    </style>

                    <!-- Action Buttons - ULTRA FAST & CLEAR -->
                    <div class="space-y-3">
                        <!-- Row 1: Apply RGB + Strobe -->
                        <div class="grid grid-cols-2 gap-3">
                            <button onclick="applyRGBFast()" class="px-4 py-2.5 bg-green-600 hover:bg-green-700 active:scale-95 text-white rounded-lg font-semibold text-sm transition shadow cursor-pointer">
                                ✅ APPLY RGB
                            </button>
                            <button onclick="startStrobeFast()" class="px-4 py-2.5 bg-orange-600 hover:bg-orange-700 active:scale-95 text-white rounded-lg font-semibold text-sm transition shadow cursor-pointer">
                                ⚡ STROBE
                            </button>
                        </div>
                        
                        <!-- Row 2: Stop Effect -->
                        <button onclick="stopStrobeFast()" class="w-full px-4 py-2.5 bg-red-600 hover:bg-red-700 active:scale-95 text-white rounded-lg font-semibold text-sm transition shadow cursor-pointer">
                            ⛔ STOP EFFECT
                        </button>
                        
                        <!-- Row 3: Save + Load -->
                        <div class="grid grid-cols-2 gap-3">
                            <button wire:click="saveColor" class="px-4 py-2.5 bg-purple-600 hover:bg-purple-700 active:scale-95 text-white rounded-lg font-semibold text-sm transition shadow cursor-pointer">
                                💾 Save
                            </button>
                            <button wire:click="loadSavedColor" class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 active:scale-95 text-white rounded-lg font-semibold text-sm transition shadow cursor-pointer">
                                📂 Load
                            </button>
                        </div>
                        
                        <!-- Row 4: Save as Effect -->
                        <button wire:click="openSaveEffectModal" wire:loading.attr="disabled" class="w-full px-4 py-2.5 bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 active:scale-95 text-white rounded-lg font-semibold text-sm transition shadow cursor-pointer disabled:opacity-50">
                            <div wire:loading.remove wire:target="openSaveEffectModal">
                                ✨ SAVE AS EFFECT
                            </div>
                            <div wire:loading wire:target="openSaveEffectModal" class="flex items-center justify-center gap-2">
                                <svg class="animate-spin w-4 h-4" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span>Loading...</span>
                            </div>
                        </button>
                        
                        <!-- Row 5: Reset -->
                        <button onclick="resetRGBFast()" class="w-full px-4 py-2.5 bg-gray-300 hover:bg-gray-400 active:scale-95 text-gray-800 rounded-lg font-semibold text-sm transition shadow cursor-pointer">
                            🔄 RESET
                        </button>
                    </div>
                    
                    <!-- Saved Color Indicator -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($selectedLight && $selectedLight->saved_color): ?>
                        <div class="p-3 bg-gradient-to-r from-purple-50 to-indigo-50 rounded-lg border border-purple-200">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-8 h-8 rounded-lg shadow-sm border-2 border-white" style="background-color: <?php echo e($selectedLight->saved_color); ?>;"></div>
                                    <div>
                                        <div class="text-xs font-semibold text-gray-700">Saved Color</div>
                                        <div class="text-xs font-mono text-gray-600"><?php echo e($selectedLight->saved_color); ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <!-- Preview Output - RGB Only (3 Channels) -->
                    <div class="p-4 bg-white rounded-lg border border-gray-200">
                        <label class="block text-sm font-semibold text-gray-700 mb-3">Preview Output</label>
                        <div class="flex gap-2.5">
                            <!-- CH Red -->
                            <div class="flex-1 text-center">
                                <div class="w-full h-20 rounded-lg shadow-sm mb-2 border border-gray-200" style="background-color: rgb(<?php echo e($previewR); ?>, 0, 0);"></div>
                                <div class="text-xs font-bold text-gray-700">Red</div>
                                <div class="text-xs text-gray-500"><?php echo e($previewR); ?></div>
                            </div>
                            
                            <!-- CH Green -->
                            <div class="flex-1 text-center">
                                <div class="w-full h-20 rounded-lg shadow-sm mb-2 border border-gray-200" style="background-color: rgb(0, <?php echo e($previewG); ?>, 0);"></div>
                                <div class="text-xs font-bold text-gray-700">Green</div>
                                <div class="text-xs text-gray-500"><?php echo e($previewG); ?></div>
                            </div>
                            
                            <!-- CH Blue -->
                            <div class="flex-1 text-center">
                                <div class="w-full h-20 rounded-lg shadow-sm mb-2 border border-gray-200" style="background-color: rgb(0, 0, <?php echo e($previewB); ?>);"></div>
                                <div class="text-xs font-bold text-gray-700">Blue</div>
                                <div class="text-xs text-gray-500"><?php echo e($previewB); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add/Edit Modal -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($showAddModal): ?>
        <div class="fixed inset-0 z-50 flex items-center justify-center px-4 bg-black/60 backdrop-blur-sm" wire:click.self="closeModal">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden transform transition-all">
                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-2xl font-bold text-white"><?php echo e($editingId ? 'Edit Channel' : 'Add New Channel'); ?></h3>
                        <button wire:click="closeModal" type="button" class="text-white hover:text-gray-200 cursor-pointer active:scale-95 transition">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Modal Body -->
                <div class="p-6 space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Channel Name</label>
                        <input type="text" wire:model="name" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition" placeholder="e.g., Lampu Kiri">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-600 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">DMX Start Address</label>
                        <input type="number" wire:model.live="dmx_start_address" min="1" max="<?php echo e($maxChannels); ?>" class="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['dmx_start_address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-600 text-sm"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div class="p-4 bg-blue-50 border-l-4 border-blue-400 rounded text-sm text-blue-700">
                        <div class="font-semibold mb-1">ℹ️ RGB Light (3 channels)</div>
                        <div>Will use DMX <?php echo e($dmx_start_address); ?> - <?php echo e((int)$dmx_start_address + 2); ?> (Red, Green, Blue)</div>
                    </div>
                </div>

                <!-- Modal Footer -->
                <div class="bg-gray-50 px-6 py-4 flex justify-end space-x-3">
                    <button wire:click="closeModal" type="button" class="px-5 py-2.5 bg-white border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 cursor-pointer transition">
                        Cancel
                    </button>
                    <button wire:click="saveLight" type="button" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold cursor-pointer transition active:scale-95">
                        <?php echo e($editingId ? 'Update Channel' : 'Add Channel'); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>

<!-- Save Effect Modal -->
<div x-data="{ showModal: <?php if ((object) ('showSaveEffectModal') instanceof \Livewire\WireDirective) : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('showSaveEffectModal'->value()); ?>')<?php echo e('showSaveEffectModal'->hasModifier('live') ? '.live' : ''); ?><?php else : ?>window.Livewire.find('<?php echo e($__livewire->getId()); ?>').entangle('<?php echo e('showSaveEffectModal'); ?>')<?php endif; ?> }" 
     x-show="showModal" 
     x-cloak
     class="fixed inset-0 z-[9999] flex items-center justify-center px-4 bg-black/60 backdrop-blur-sm">
    <div @click.away="showModal = false" class="bg-white rounded-xl shadow-2xl overflow-hidden transform transition-all" style="width: 280px;">
        <!-- Modal Header - Compact -->
        <div class="bg-gradient-to-r from-blue-600 to-cyan-600 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center space-x-2">
                <span class="text-xl">✨</span>
                <h3 class="text-base font-bold text-white">Save Effect</h3>
            </div>
            <button wire:click="closeSaveEffectModal" type="button" class="text-white hover:text-gray-200 cursor-pointer active:scale-95 transition">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

            <!-- Modal Body - Compact -->
            <div class="p-4 space-y-3">
                <!-- Preview Color - Smaller -->
                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border border-gray-200">
                    <div class="w-12 h-12 rounded-lg shadow border-2 border-white flex-shrink-0" style="background-color: rgb(<?php echo e($testR); ?>, <?php echo e($testG); ?>, <?php echo e($testB); ?>);"></div>
                    <div class="flex-1 min-w-0">
                        <div class="text-xs font-bold text-gray-800">RGB(<?php echo e($testR); ?>, <?php echo e($testG); ?>, <?php echo e($testB); ?>)</div>
                        <div class="text-xs text-gray-500">Preview</div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Effect Name *</label>
                    <input type="text" wire:model="effectName" class="w-full px-3 py-2 text-sm border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition" placeholder="e.g., Merah Terang">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['effectName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <span class="text-red-600 text-xs"><?php echo e($message); ?></span> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1.5">Description (Optional)</label>
                    <textarea wire:model="effectDescription" rows="2" class="w-full px-3 py-2 text-sm border-2 border-gray-300 rounded-lg focus:border-blue-500 focus:ring-2 focus:ring-blue-200 outline-none transition resize-none" placeholder="Deskripsi..."></textarea>
                </div>

                <div class="p-2 bg-blue-50 border-l-4 border-blue-400 rounded text-xs text-blue-700">
                    💡 Effect bisa digunakan di Choreography Editor
                </div>
            </div>

            <!-- Modal Footer - Compact -->
            <div class="bg-gray-50 px-4 py-3 flex justify-end space-x-2">
                <button wire:click="closeSaveEffectModal" type="button" class="px-4 py-2 text-sm bg-white border-2 border-gray-300 text-gray-700 rounded-lg font-semibold hover:bg-gray-50 cursor-pointer transition">
                    Cancel
                </button>
                <button wire:click="saveEffect" type="button" class="px-4 py-2 text-sm bg-gradient-to-r from-blue-600 to-cyan-600 hover:from-blue-700 hover:to-cyan-700 text-white rounded-lg font-semibold cursor-pointer transition active:scale-95">
                    ✨ Save
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Saved Effects List (Below Main Grid) -->
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($savedEffects->isNotEmpty()): ?>
<div class="mt-6">
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-blue-50 to-cyan-50 border-b border-gray-200 px-5 py-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                        <span class="text-2xl">✨</span>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Saved Effects</h3>
                        <p class="text-xs text-gray-600">Effects yang sudah disimpan • Bisa dipakai di Choreography Editor</p>
                    </div>
                </div>
                <span class="px-3 py-1 bg-blue-600 text-white rounded-full text-sm font-bold"><?php echo e($savedEffects->count()); ?></span>
            </div>
        </div>

        <!-- Effects Grid -->
        <div class="p-5">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $savedEffects; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $effect): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="bg-white border-2 border-gray-200 rounded-lg p-4 hover:border-blue-400 hover:shadow-md transition">
                        <div class="flex items-start gap-3">
                            <!-- Color Preview -->
                            <div class="w-16 h-16 rounded-lg shadow-lg border-2 border-white flex-shrink-0" style="background-color: rgb(<?php echo e($effect->rgb_r); ?>, <?php echo e($effect->rgb_g); ?>, <?php echo e($effect->rgb_b); ?>);"></div>
                            
                            <!-- Info -->
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-bold text-gray-800 truncate"><?php echo e($effect->name); ?></h4>
                                <p class="text-xs text-gray-500 mt-0.5">RGB(<?php echo e($effect->rgb_r); ?>, <?php echo e($effect->rgb_g); ?>, <?php echo e($effect->rgb_b); ?>)</p>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($effect->description): ?>
                                    <p class="text-xs text-gray-600 mt-1 line-clamp-2"><?php echo e($effect->description); ?></p>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="flex items-center justify-between mt-2">
                                    <span class="text-xs text-gray-400"><?php echo e($effect->created_at->diffForHumans()); ?></span>
                                    <button wire:click="deleteEffect(<?php echo e($effect->id); ?>)" wire:confirm="Delete effect '<?php echo e($effect->name); ?>'?" class="text-red-500 hover:text-red-700 cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

<!-- Note: RGB Control functions are now loaded globally in app.blade.php -->

</div>
<!-- Close wrapper div --><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\channel-configuration.blade.php ENDPATH**/ ?>