<style>
    /* Marquee animation - scroll kanan ke kiri, hilang, muncul lagi dari kanan */
    @keyframes marquee {
        0% {
            transform: translateX(100%);
        }
        100% {
            transform: translateX(-100%);
        }
    }

    .marquee-container {
        overflow: hidden;
        position: relative;
    }

    .marquee-text {
        display: inline-block;
        white-space: nowrap;
        animation: marquee 10s linear infinite;
    }

    /* Lebih cepat saat hover */
    .group:hover .marquee-text {
        animation-duration: 5s;
    }
</style>

<div class="space-y-8" x-data="{ 
    viewSchedulesModal: false
}">
    
    <!-- Header -->
    <div class="bg-white border-b-2 border-gray-200 rounded-xl p-6 mb-6 shadow-sm">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-1 flex items-center space-x-3">
                    <div class="w-10 h-10 bg-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span>Show Manager</span>
                </h2>
                <p class="text-gray-600 ml-13">Kelola dan mainkan choreography air mancur</p>
            </div>
            <div class="flex space-x-3">
                <button type="button"
                        @click="viewSchedulesModal = true"
                        class="px-5 py-2.5 bg-slate-700 hover:bg-slate-800 text-white rounded-lg font-semibold transition flex items-center space-x-2 cursor-pointer active:scale-95">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>Lihat Jadwal</span>
                </button>
                <a href="/choreography-editor" wire:navigate class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition flex items-center space-x-2 cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Buat Show Baru</span>
                </a>
            </div>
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
            <button type="button"
                    x-on:click="$wire.call('stopShow')"
                    wire:loading.attr="disabled"
                    wire:loading.class="opacity-50"
                    class="px-6 py-3 bg-gradient-to-r from-red-500 to-pink-500 hover:from-red-600 hover:to-pink-600 text-white rounded-xl font-semibold transition-all shadow-lg hover:shadow-red-500/50 flex items-center space-x-2 cursor-pointer active:scale-95">
                <svg wire:loading.remove wire:target="stopShow" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M6 6h12v12H6z"></path>
                </svg>
                <svg wire:loading wire:target="stopShow" class="animate-spin w-5 h-5" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                <span>Stop Show</span>
            </button>
        </div>
    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <!-- Shows Grid - Clean Modern Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $shows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $show): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
        <div class="bg-white rounded-xl border border-gray-200 hover:border-blue-500 hover:shadow-xl transition-all duration-300 overflow-hidden group">
            <!-- Header Compact & Clean dengan Marquee Animation -->
            <div class="bg-gradient-to-r from-blue-600 to-blue-500 p-3">
                <div class="flex items-center justify-between mb-1.5">
                    <!-- Title dengan Marquee - scroll horizontal -->
                    <div class="flex-1 marquee-container mr-2">
                        <h3 class="marquee-text text-sm font-bold text-white">
                            <?php echo e($show->name); ?>

                        </h3>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentlyPlaying == $show->id): ?>
                    <span class="px-2 py-0.5 bg-green-400 text-white rounded text-xs font-bold flex items-center space-x-1 flex-shrink-0">
                        <span class="w-1 h-1 bg-white rounded-full animate-pulse"></span>
                        <span>LIVE</span>
                    </span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
                
                <p class="text-blue-50 text-xs truncate mb-1.5">
                    <?php echo e($show->description ?: 'No description'); ?>

                </p>
                
                <div class="flex items-center justify-between">
                    <span class="text-blue-100 text-xs">Duration</span>
                    <span class="px-2 py-0.5 bg-white/20 backdrop-blur-sm text-white rounded text-xs font-semibold">
                        <?php echo e(gmdate('i:s', $show->duration)); ?>

                    </span>
                </div>
            </div>

            <!-- Stats Section - Compact Grid -->
            <div class="p-3 bg-gray-50 border-b border-gray-100">
                <div class="grid grid-cols-3 gap-3">
                    <div class="text-center">
                        <div class="text-xl font-bold text-blue-600 mb-0.5"><?php echo e($show->keyframes->count()); ?></div>
                        <div class="text-xs text-gray-600 font-medium">Effects</div>
                    </div>
                    <div class="text-center border-l border-r border-gray-200">
                        <div class="text-xl font-bold text-green-600 mb-0.5" data-schedule-counter="<?php echo e($show->id); ?>"><?php echo e($show->schedules->where('status', 'pending')->count()); ?></div>
                        <div class="text-xs text-gray-600 font-medium">Scheduled</div>
                    </div>
                    <div class="text-center">
                        <div class="text-sm font-bold text-gray-700 mb-0.5"><?php echo e($show->created_at->format('M d')); ?></div>
                        <div class="text-xs text-gray-500 font-medium">Created</div>
                    </div>
                </div>
            </div>

            <!-- Actions - Compact -->
            <div class="p-3 space-y-2">
                <!-- Primary Button -->
                <a href="/show/<?php echo e($show->id); ?>" wire:navigate 
                   class="w-full px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition font-semibold text-sm text-center flex items-center justify-center space-x-2 cursor-pointer group-hover:bg-blue-700">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    <span>Lihat Detail</span>
                </a>
                
                <!-- Secondary Actions dengan Loading States -->
                <div class="grid grid-cols-3 gap-1.5">
                    <button type="button"
                            onclick="openScheduleModal(<?php echo e($show->id); ?>, '<?php echo e(addslashes($show->name)); ?>')"
                            class="px-2 py-1.5 bg-green-50 hover:bg-green-100 text-green-700 rounded-md transition text-xs font-semibold border border-green-200 cursor-pointer active:scale-95">
                        <svg class="w-4 h-4 mx-auto mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        <span class="text-xs">Schedule</span>
                    </button>
                    <a href="/show/<?php echo e($show->id); ?>" wire:navigate 
                       class="px-2 py-1.5 bg-orange-50 hover:bg-orange-100 text-orange-700 rounded-md transition text-xs font-semibold text-center border border-orange-200 cursor-pointer active:scale-95">
                        <svg class="w-4 h-4 mx-auto mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        <span class="text-xs">Edit</span>
                    </a>
                    <button type="button"
                            wire:click="deleteShow(<?php echo e($show->id); ?>)"
                            wire:confirm="Are you sure you want to delete this show?"
                            wire:loading.attr="disabled"
                            wire:loading.class="opacity-50"
                            class="px-2 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 rounded-md transition text-xs font-semibold border border-red-200 cursor-pointer active:scale-95">
                        <svg wire:loading.remove wire:target="deleteShow(<?php echo e($show->id); ?>)" class="w-4 h-4 mx-auto mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        <svg wire:loading wire:target="deleteShow(<?php echo e($show->id); ?>)" class="animate-spin w-4 h-4 mx-auto mb-0.5" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-xs">Delete</span>
                    </button>
                </div>
                
                <!-- Duplicate dengan Loading -->
                <button type="button"
                        wire:click="duplicateShow(<?php echo e($show->id); ?>)"
                        wire:loading.attr="disabled"
                        wire:loading.class="opacity-50"
                        class="w-full px-3 py-1.5 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-md transition text-xs font-medium flex items-center justify-center space-x-1.5 border border-gray-200 cursor-pointer active:scale-95">
                    <svg wire:loading.remove wire:target="duplicateShow(<?php echo e($show->id); ?>)" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"></path>
                    </svg>
                    <svg wire:loading wire:target="duplicateShow(<?php echo e($show->id); ?>)" class="animate-spin w-3.5 h-3.5" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" fill="none"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span>Duplicate</span>
                </button>
            </div>
        </div>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        <div class="col-span-full">
            <div class="bg-white rounded-2xl p-12 text-center border-2 border-dashed border-gray-300">
                <div class="w-20 h-20 bg-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum Ada Show</h3>
                <p class="text-gray-600 mb-6">Mulai dengan membuat show pertama Anda</p>
                <a href="/choreography-editor" class="inline-flex items-center space-x-2 px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl font-bold transition-all hover:shadow-lg cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Buat Show</span>
                </a>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>

    <!-- Schedule Modal - Compact & No Reload -->
    <div id="schedule-modal-wrapper" 
         style="display:none;" 
         onclick="if(event.target.id === 'schedule-modal-wrapper') closeScheduleModal()"
         class="fixed inset-0 z-[9999] flex items-center justify-center px-4 bg-black/60 backdrop-blur-sm">
        <div class="bg-white rounded-lg shadow-2xl w-80 max-w-full overflow-hidden transform transition-all" onclick="event.stopPropagation()">
            <!-- Modal Header - Compact -->
            <div class="bg-gradient-to-r from-green-600 to-emerald-600 px-4 py-3 flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span class="font-bold text-white text-sm">Jadwalkan Show</span>
                </div>
                <button type="button" onclick="closeScheduleModal()" class="text-white hover:text-gray-200 cursor-pointer active:scale-95 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>

            <!-- Modal Body - Compact -->
            <div class="p-4 space-y-3">
                <input type="hidden" id="schedule-show-id-input">
                <input type="hidden" id="schedule-show-name-input">
                
                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">📅 Tanggal</label>
                    <input type="date" 
                           id="schedule-date-input"
                           min="<?php echo e(date('Y-m-d')); ?>"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-gray-700 mb-1">🕐 Waktu</label>
                    <input type="time" 
                           id="schedule-time-input"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-green-500 focus:border-green-500 text-sm">
                </div>
                
                <div class="bg-blue-50 border-l-4 border-blue-400 p-2 rounded text-xs text-blue-700">
                    💡 Auto-play saat waktu tiba
                </div>
            </div>

            <!-- Modal Footer - Compact -->
            <div class="bg-gray-50 px-4 py-2.5 flex justify-end space-x-2">
                <button type="button"
                        onclick="closeScheduleModal()"
                        class="px-3 py-1.5 bg-white border border-gray-300 text-gray-700 rounded-md font-medium hover:bg-gray-50 cursor-pointer text-xs active:scale-95 transition">
                    Batal
                </button>
                <button type="button"
                        id="submit-schedule-btn"
                        onclick="submitScheduleModal()"
                        class="px-4 py-1.5 bg-green-600 hover:bg-green-700 text-white rounded-md font-semibold cursor-pointer text-xs active:scale-95 transition">
                    ✓ Jadwalkan
                </button>
            </div>
        </div>
    </div>

    <!-- View All Schedules Modal -->
    <div x-show="viewSchedulesModal" 
         x-cloak
         @keydown.escape.window="viewSchedulesModal = false"
         class="fixed inset-0 z-50 flex items-center justify-center px-4 bg-black/60 backdrop-blur-sm">
        <div @click.away="viewSchedulesModal = false" 
             class="bg-white rounded-2xl shadow-2xl max-w-4xl w-full overflow-hidden transform transition-all max-h-[90vh] flex flex-col">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-green-500 to-emerald-500 px-6 py-5 flex-shrink-0">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-lg border-2 border-white/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-2xl font-bold text-white">Jadwal Aktif</h3>
                            <p class="text-green-50 text-sm">Semua schedule show yang sudah dijadwalkan</p>
                        </div>
                    </div>
                    <button type="button"
                            @click="viewSchedulesModal = false"
                            class="text-white hover:text-white transition cursor-pointer active:scale-95 w-10 h-10 rounded-lg hover:bg-white/20 flex items-center justify-center">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body - Scrollable -->
            <div class="p-6 overflow-y-auto flex-1 bg-gray-50">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingSchedules->isEmpty() && $completedSchedules->isEmpty()): ?>
                    <div class="text-center py-16">
                        <div class="w-24 h-24 bg-gradient-to-br from-gray-100 to-gray-200 rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-inner">
                            <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-3">Belum Ada Jadwal</h3>
                        <p class="text-gray-600 mb-6 max-w-md mx-auto">Klik tombol "Schedule" di show card untuk mulai jadwalkan show</p>
                        <button type="button"
                                @click="viewSchedulesModal = false"
                                class="px-8 py-3 bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600 text-white rounded-xl font-semibold transition shadow-lg hover:shadow-xl cursor-pointer active:scale-95">
                            Tutup
                        </button>
                    </div>
                <?php else: ?>
                    <!-- Pending Schedules -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($pendingSchedules->isNotEmpty()): ?>
                        <div class="mb-6">
                            <div class="flex items-center space-x-2 mb-4">
                                <div class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></div>
                                <h4 class="text-xl font-bold text-gray-900">Menunggu</h4>
                                <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-bold"><?php echo e($pendingSchedules->count()); ?></span>
                            </div>
                            <div class="space-y-3">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pendingSchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'pending-schedule-'.e($schedule->id).''; ?>wire:key="pending-schedule-<?php echo e($schedule->id); ?>" 
                                         x-data="{ cancelled: false }"
                                         x-show="!cancelled"
                                         x-transition
                                         class="bg-white border-2 border-yellow-200 rounded-xl p-5 hover:shadow-lg transition-all group">
                                        <div class="flex items-start justify-between gap-4">
                                            <div class="flex-1">
                                                <div class="flex items-center gap-2 mb-3">
                                                    <div style="background: linear-gradient(to bottom right, #fbbf24, #fb923c); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);" class="w-10 h-10 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <svg style="color: white;" class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M8 5v14l11-7z"></path>
                                                        </svg>
                                                    </div>
                                                    <h5 class="font-bold text-gray-900 text-lg leading-tight"><?php echo e($schedule->show->name); ?></h5>
                                                </div>
                                                <div class="flex flex-wrap items-center gap-3 text-sm">
                                                    <div style="background: #f9fafb;" class="flex items-center space-x-2 px-3 py-1.5 rounded-lg">
                                                        <svg style="color: #2563eb;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                                        </svg>
                                                        <span style="color: #374151;" class="font-semibold"><?php echo e($schedule->scheduled_at->format('d M Y')); ?></span>
                                                    </div>
                                                    <div style="background: #f9fafb;" class="flex items-center space-x-2 px-3 py-1.5 rounded-lg">
                                                        <svg style="color: #16a34a;" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                        <span style="color: #374151;" class="font-semibold"><?php echo e($schedule->scheduled_at->format('H:i')); ?></span>
                                                    </div>
                                                    <span style="background: #fef3c7; color: #92400e;" class="px-3 py-1.5 rounded-lg font-bold text-xs">
                                                        ⏳ <?php echo e($schedule->scheduled_at->diffForHumans()); ?>

                                                    </span>
                                                </div>
                                            </div>
                                            <button type="button"
                                                    @click="
                                                        cancelled = true;
                                                        fetch('/api/schedule/<?php echo e($schedule->id); ?>/cancel', {
                                                            method: 'POST',
                                                            headers: {
                                                                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                                                                'Content-Type': 'application/json'
                                                            }
                                                        })
                                                        .then(response => response.json())
                                                        .then(data => {
                                                            if(data.success) {
                                                                console.log('Schedule cancelled successfully');
                                                                setTimeout(() => window.location.reload(), 500);
                                                            } else {
                                                                alert(data.message);
                                                                cancelled = false;
                                                            }
                                                        })
                                                        .catch(error => {
                                                            console.error('Error:', error);
                                                            alert('Failed to cancel schedule');
                                                            cancelled = false;
                                                        });
                                                    "
                                                    style="background: linear-gradient(to right, #ef4444, #ec4899); color: white;"
                                                    class="px-5 py-2.5 hover:from-red-600 hover:to-pink-600 rounded-lg text-sm font-bold transition shadow-md hover:shadow-lg cursor-pointer active:scale-95 flex-shrink-0">
                                                Cancel
                                            </button>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <!-- Completed/Other Schedules -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($completedSchedules->isNotEmpty()): ?>
                        <div>
                            <div class="flex items-center space-x-2 mb-4">
                                <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <h4 class="text-xl font-bold text-gray-900">Riwayat</h4>
                                <span class="px-3 py-1 bg-gray-200 text-gray-700 rounded-full text-sm font-bold"><?php echo e($completedSchedules->count()); ?></span>
                            </div>
                            <div class="space-y-2">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $completedSchedules->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="bg-white border border-gray-200 rounded-lg p-4 hover:shadow-md transition-all">
                                        <div class="flex items-center justify-between gap-4">
                                            <div class="flex items-center gap-3 flex-1">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($schedule->status === 'completed'): ?>
                                                    <div style="background: #dcfce7;" class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <svg style="color: #16a34a;" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    </div>
                                                <?php elseif($schedule->status === 'cancelled'): ?>
                                                    <div style="background: #fee2e2;" class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <svg style="color: #dc2626;" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                        </svg>
                                                    </div>
                                                <?php elseif($schedule->status === 'playing'): ?>
                                                    <div style="background: #dbeafe;" class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <svg style="color: #2563eb;" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M8 5v14l11-7z"></path>
                                                        </svg>
                                                    </div>
                                                <?php else: ?>
                                                    <div style="background: #f3f4f6;" class="w-8 h-8 rounded-lg flex items-center justify-center flex-shrink-0">
                                                        <svg style="color: #4b5563;" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                                            <path d="M8 5v14l11-7z"></path>
                                                        </svg>
                                                    </div>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                                
                                                <div class="flex-1 min-w-0">
                                                    <h5 class="font-semibold text-gray-900 text-sm truncate mb-1"><?php echo e($schedule->show->name); ?></h5>
                                                    <div class="flex items-center gap-3 text-xs text-gray-500">
                                                        <span>📅 <?php echo e($schedule->scheduled_at->format('d M Y')); ?></span>
                                                        <span>🕐 <?php echo e($schedule->scheduled_at->format('H:i')); ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($schedule->status === 'completed'): ?>
                                                <span style="background: #dcfce7; color: #15803d;" class="px-3 py-1.5 rounded-lg font-semibold text-xs flex-shrink-0">
                                                    ✓ Selesai
                                                </span>
                                            <?php elseif($schedule->status === 'cancelled'): ?>
                                                <span style="background: #fee2e2; color: #b91c1c;" class="px-3 py-1.5 rounded-lg font-semibold text-xs flex-shrink-0">
                                                    ✗ Dibatalkan
                                                </span>
                                            <?php elseif($schedule->status === 'playing'): ?>
                                                <span style="background: #dbeafe; color: #1d4ed8;" class="px-3 py-1.5 rounded-lg font-semibold text-xs flex-shrink-0">
                                                    ▶ Playing
                                                </span>
                                            <?php else: ?>
                                                <span style="background: #f3f4f6; color: #374151;" class="px-3 py-1.5 rounded-lg font-semibold text-xs flex-shrink-0">
                                                    <?php echo e(ucfirst($schedule->status)); ?>

                                                </span>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </div>
                                    </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- Modal Footer -->
            <div class="bg-white px-6 py-4 flex justify-end flex-shrink-0 border-t border-gray-200">
                <button type="button"
                        @click="viewSchedulesModal = false"
                        style="background: linear-gradient(to right, #374151, #1f2937); color: white;"
                        class="px-8 py-3 hover:from-gray-800 hover:to-gray-900 rounded-xl font-semibold transition shadow-md hover:shadow-lg cursor-pointer active:scale-95 flex items-center space-x-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <span>Tutup</span>
                </button>
            </div>
        </div>
    </div>
</div>
<?php /**PATH C:\projectwater\resources\views/livewire/show-manager.blade.php ENDPATH**/ ?>