<div class="space-y-8" x-data="{ 
    viewSchedulesModal: false
}">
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
        
        /* Slide in animation for notifications */
        @keyframes slideInRight {
            from {
                transform: translateX(400px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
    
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

    <!-- Enable Audio Banner - Show Once Until Enabled -->
    <div id="enable-audio-banner" 
         style="display: none;"
         class="bg-gradient-to-r from-orange-500 to-red-500 border-2 border-orange-300 p-6 rounded-2xl shadow-2xl animate-pulse">
        <div class="flex justify-between items-center">
            <div class="flex items-center space-x-4">
                <div class="w-14 h-14 bg-white rounded-xl flex items-center justify-center shadow-lg">
                    <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15H4a1 1 0 01-1-1v-4a1 1 0 011-1h1.586l4.707-4.707C10.923 3.663 12 4.109 12 5v14c0 .891-1.077 1.337-1.707.707L5.586 15z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-white font-bold text-xl mb-1">🎵 Audio Auto-Play Perlu Diaktifkan</p>
                    <p class="text-orange-100 text-sm">Klik tombol di sebelah kanan untuk enable audio auto-play. Setelah diklik sekali, semua schedule akan auto-play tanpa perlu klik lagi.</p>
                </div>
            </div>
            <button type="button"
                    id="enable-audio-btn"
                    onclick="enableAudioAutoplay()"
                    class="px-8 py-4 bg-white hover:bg-gray-100 text-orange-600 rounded-xl font-bold text-lg transition-all shadow-2xl hover:shadow-orange-500/50 flex items-center space-x-3 cursor-pointer active:scale-95 border-2 border-orange-200">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Aktifkan Audio</span>
            </button>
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
            <!-- Bedakan warna header berdasarkan source -->
            <div class="<?php echo e($show->source === 'effect-tester' ? 'bg-gradient-to-r from-purple-600 to-pink-500' : 'bg-gradient-to-r from-blue-600 to-blue-500'); ?> p-3">
                <div class="flex items-center justify-between mb-1.5">
                    <!-- Title dengan Marquee - scroll horizontal -->
                    <div class="flex-1 marquee-container mr-2">
                        <h3 class="marquee-text text-sm font-bold text-white">
                            <?php echo e($show->name); ?>

                        </h3>
                    </div>
                    <div class="flex items-center space-x-1 flex-shrink-0">
                        <!-- Source Badge -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($show->source === 'effect-tester'): ?>
                            <span class="px-2 py-0.5 bg-white/30 backdrop-blur-sm text-white rounded text-xs font-bold">
                                ✨ Effect
                            </span>
                        <?php else: ?>
                            <span class="px-2 py-0.5 bg-white/30 backdrop-blur-sm text-white rounded text-xs font-bold">
                                🎵 Audio
                            </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($currentlyPlaying == $show->id): ?>
                        <span class="px-2 py-0.5 bg-green-400 text-white rounded text-xs font-bold flex items-center space-x-1">
                            <span class="w-1 h-1 bg-white rounded-full animate-pulse"></span>
                            <span>LIVE</span>
                        </span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                
                <p class="<?php echo e($show->source === 'effect-tester' ? 'text-purple-50' : 'text-blue-50'); ?> text-xs truncate mb-1.5">
                    <?php echo e($show->description ?: 'No description'); ?>

                </p>
                
                <div class="flex items-center justify-between">
                    <span class="<?php echo e($show->source === 'effect-tester' ? 'text-purple-100' : 'text-blue-100'); ?> text-xs">Duration</span>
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
                            onclick="
                                if(confirm('Are you sure you want to delete this show? This action cannot be undone.')) { 
                                    // Hide card immediately for instant feedback
                                    this.closest('.bg-white').style.opacity = '0.5';
                                    this.closest('.bg-white').style.pointerEvents = 'none';
                                    
                                    // Call Livewire delete
                                    window.Livewire.find('<?php echo e($_instance->getId()); ?>').deleteShow(<?php echo e($show->id); ?>).then(() => {
                                        // Remove card from DOM after Livewire confirms
                                        this.closest('.bg-white').remove();
                                    });
                                }
                            "
                            class="px-2 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 rounded-md transition text-xs font-semibold border border-red-200 cursor-pointer active:scale-95">
                        <svg class="w-4 h-4 mx-auto mb-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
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

    <!-- Timer Show Modal -->
    <div x-show="$wire.showTimerModal"
         x-cloak
         class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
         @click.self="$wire.set('showTimerModal', false)">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
                <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span>Create Timer Show</span>
                </h3>
                <p class="text-purple-100 text-sm mt-1">Show without audio, manual duration</p>
            </div>

            <!-- Body -->
            <div class="p-6 space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Show Name *</label>
                    <input type="text"
                           wire:model="timerShowName"
                           placeholder="Timer Show Name"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['timerShowName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Duration (seconds) *</label>
                    <input type="number"
                           wire:model="timerShowDuration"
                           min="10" 
                           max="600"
                           step="1"
                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                    <p class="text-xs text-gray-500 mt-1">
                        10 seconds to 10 minutes (<?php echo e(gmdate('i:s', $timerShowDuration)); ?> minutes)
                    </p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['timerShowDuration'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                    <p class="text-sm text-purple-900 flex items-start space-x-2">
                        <svg class="w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                        </svg>
                        <span>
                            <strong>Timer Show</strong> doesn't use audio. You manually set the duration and choreograph effects on a timeline.
                        </span>
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 flex space-x-3">
                <button @click="$wire.set('showTimerModal', false)"
                        class="flex-1 px-4 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold transition">
                    Cancel
                </button>
                <button wire:click="createTimerShow"
                        class="flex-1 px-4 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg hover:from-purple-700 hover:to-pink-700 font-semibold transition shadow-lg">
                    Create & Edit
                </button>
            </div>
        </div>
    </div>

<script>
// ===================================================================
// AUTO-PLAY SCHEDULED SHOWS - BULLETPROOF VERSION v2
// ===================================================================
// CRITICAL FIX: Separate audio and lights completely
// LIGHTS MUST WORK even if audio or network fails
// NO service worker, NO caching issues

// Use window scope to prevent duplicate declaration errors
window.scheduleCheckInterval = window.scheduleCheckInterval || null;
window.playedSchedules = window.playedSchedules || new Set();
window.lastCheckHadSchedules = window.lastCheckHadSchedules || false;

function startScheduleAutoCheck() {
    console.log('[Schedule Auto-Play] ✅ ENABLED - Bulletproof v2');
    console.log('[Schedule Auto-Play] 💡 Lights and audio are INDEPENDENT');
    console.log('[Schedule Auto-Play] ⏰ Checking every 5 seconds');
    
    // Clear existing interval if any
    if (window.scheduleCheckInterval) {
        clearInterval(window.scheduleCheckInterval);
    }
    
    // Wait for Livewire to initialize
    setTimeout(() => {
        checkAndPlayScheduledShows();
        
        // Check every 5 seconds
        window.scheduleCheckInterval = setInterval(() => {
            checkAndPlayScheduledShows();
        }, 5000);
    }, 2000);
}

async function checkAndPlayScheduledShows() {
    try {
        // Check if Livewire is ready
        if (typeof window.Livewire.find('<?php echo e($_instance->getId()); ?>') === 'undefined' || !window.Livewire.find('<?php echo e($_instance->getId()); ?>')) {
            return;
        }
        
        const schedules = await window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('checkPendingSchedules');
        
        if (!schedules || schedules.length === 0) {
            if (lastCheckHadSchedules) {
                console.log('[Schedule Auto-Play] ℹ️ No pending schedules');
                lastCheckHadSchedules = false;
            }
            return;
        }
        
        lastCheckHadSchedules = true;
        const now = Date.now();
        
        for (const schedule of schedules) {
            const scheduleKey = `${schedule.id}_${schedule.scheduled_at}`;
            
            if (window.playedSchedules.has(scheduleKey)) {
                continue;
            }
            
            const scheduledTime = new Date(schedule.scheduled_at).getTime();
            const diffMs = scheduledTime - now;
            const diffSeconds = Math.round(diffMs / 1000);
            
            // DEBUG: Log timing for every schedule
            console.log(`[Schedule Auto-Play] 🔍 Schedule #${schedule.id} "${schedule.show_name}": diffSeconds=${diffSeconds}s`);
            
            // PRELOAD AUDIO 40 seconds before schedule time (earlier than countdown)
            // This ensures audio is FULLY LOADED when countdown reaches 0
            if (diffSeconds > 0 && diffSeconds <= 45 && schedule.audio_file) {
                const preloadKey = `preload_${schedule.id}`;
                
                if (!window[preloadKey]) {
                    let audioUrl = schedule.audio_file;
                    
                    // NORMALIZE URL: Extract filename from path
                    // Handle both formats:
                    // - "/storage/audio/123.mp3" -> "123.mp3"
                    // - "audio/123.mp3" -> "123.mp3"
                    // - "123.mp3" -> "123.mp3"
                    const filename = audioUrl.split('/').pop();
                    
                    // Use FAST API route with cache-busting (prevent 404 cache)
                    const timestamp = Date.now();
                    audioUrl = `/api/audio/${filename}?t=${timestamp}`;
                    
                    console.log(`[Schedule Auto-Play] 📥 PRELOADING audio "${schedule.show_name}" (${diffSeconds}s until play)`);
                    console.log(`[Schedule Auto-Play] 📥 Original audio_file: ${schedule.audio_file}`);
                    console.log(`[Schedule Auto-Play] 📥 Extracted filename: ${filename}`);
                    console.log(`[Schedule Auto-Play] 📥 Final audio URL (with cache-bust): ${audioUrl}`);
                    
                    const preloadAudio = new Audio();
                    preloadAudio.src = audioUrl;
                    preloadAudio.preload = 'auto';
                    preloadAudio.volume = 1.0;
                    
                    // NO NEED crossOrigin for same-origin audio (localhost to localhost)
                    // preloadAudio.crossOrigin = 'anonymous'; // REMOVED - causes CORS error
                    
                    // Start loading immediately
                    preloadAudio.load();
                    
                    console.log(`[Schedule Auto-Play] 🎵 Preload started - ReadyState: ${preloadAudio.readyState}, NetworkState: ${preloadAudio.networkState}`);
                    
                    // Monitor loading progress
                    preloadAudio.addEventListener('loadeddata', () => {
                        console.log(`[Schedule Auto-Play] 📊 Audio data loaded (readyState: ${preloadAudio.readyState})`);
                    });
                    
                    preloadAudio.addEventListener('canplaythrough', () => {
                        console.log(`[Schedule Auto-Play] ✅ Audio FULLY loaded and ready to play! (readyState: ${preloadAudio.readyState})`);
                    });
                    
                    preloadAudio.addEventListener('error', (e) => {
                        console.error(`[Schedule Auto-Play] ❌ Audio preload ERROR!`);
                        console.error(`[Schedule Auto-Play] ❌ Audio URL: ${audioUrl}`);
                        console.error(`[Schedule Auto-Play] ❌ Network State: ${preloadAudio.networkState}`);
                        console.error(`[Schedule Auto-Play] ❌ Ready State: ${preloadAudio.readyState}`);
                        
                        if (preloadAudio.error) {
                            console.error(`[Schedule Auto-Play] ❌ Error Code: ${preloadAudio.error.code}`);
                            console.error(`[Schedule Auto-Play] ❌ Error Message: ${preloadAudio.error.message}`);
                            
                            // Decode error codes
                            const errorCodes = {
                                1: 'MEDIA_ERR_ABORTED - Download aborted by user',
                                2: 'MEDIA_ERR_NETWORK - Network error while downloading',
                                3: 'MEDIA_ERR_DECODE - Error decoding audio file',
                                4: 'MEDIA_ERR_SRC_NOT_SUPPORTED - Audio format not supported or file not found'
                            };
                            console.error(`[Schedule Auto-Play] ❌ Error Type: ${errorCodes[preloadAudio.error.code] || 'Unknown'}`);
                        }
                        
                        // Don't store failed preload
                        delete window[preloadKey];
                    });
                    
                    // Store globally
                    window[preloadKey] = preloadAudio;
                    
                    console.log(`[Schedule Auto-Play] ⏳ Audio preloading started... (will be ready in ~10-15s)`);
                }
            }
            
            // Only log when within 30 seconds
            if (Math.abs(diffSeconds) <= 30 && diffSeconds > 0) {
                console.log(`[Schedule Auto-Play] ⏰ "${schedule.show_name}" in ${diffSeconds}s`);
            }
            
            // PRECISE TIMING: Detect within ±60 second window (diperlebar dari ±15)
            // Ini untuk handle jika browser tab tidak aktif atau system lag
            if (diffSeconds >= -60 && diffSeconds <= 30) {
                
                // If we're EARLY (positive diffSeconds), wait until exact time
                if (diffSeconds > 0) {
                    console.log(`[Schedule Auto-Play] ⏰ WAITING ${diffSeconds}s before playing "${schedule.show_name}"`);
                    
                    // Mark as scheduled to prevent duplicate scheduling
                    if (!window.playedSchedules.has(scheduleKey)) {
                        window.playedSchedules.add(scheduleKey);
                        
                        // Show countdown notification
                        const countdownNotif = document.createElement('div');
                        countdownNotif.id = 'countdown-' + schedule.id;
                        countdownNotif.innerHTML = `
                            <div style="display:flex;align-items:center;gap:12px;">
                                <div style="width:40px;height:40px;background:#f59e0b;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;">⏰</div>
                                <div>
                                    <div style="font-weight:600;font-size:14px;">${schedule.show_name}</div>
                                    <div style="font-size:12px;opacity:0.9;">Starting in <span id="countdown-timer-${schedule.id}">${diffSeconds}</span>s...</div>
                                </div>
                            </div>
                        `;
                        countdownNotif.style.cssText = 'position:fixed;bottom:20px;right:20px;background:#1f2937;color:white;padding:15px 20px;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.5);z-index:9999;font-family:system-ui;max-width:300px;';
                        document.body.appendChild(countdownNotif);
                        
                        // Update countdown every second
                        let remainingSeconds = diffSeconds;
                        const countdownInterval = setInterval(() => {
                            remainingSeconds--;
                            const timerElement = document.getElementById('countdown-timer-' + schedule.id);
                            if (timerElement) {
                                timerElement.textContent = remainingSeconds;
                            }
                            
                            if (remainingSeconds <= 0) {
                                clearInterval(countdownInterval);
                                if (countdownNotif) countdownNotif.remove();
                            }
                        }, 1000);
                        
                        // Schedule exact playback - PERFECTLY SYNCHRONIZED!
                        setTimeout(() => {
                            console.log(`[Schedule Auto-Play] 🎬 EXACT TIME! Playing "${schedule.show_name}"`);
                            console.log(`[Schedule Auto-Play] 🔍 Schedule data:`, schedule);
                            
                            // Remove countdown
                            const notif = document.getElementById('countdown-' + schedule.id);
                            if (notif) notif.remove();
                            
                            // 1. Start LIGHTS FIRST (needs HTTP request time ~100-200ms)
                            if (schedule.keyframes && schedule.keyframes.length > 0) {
                                console.log('[Schedule Auto-Play] 💡 Starting LIGHTS:', schedule.keyframes.length, 'keyframes');
                                console.log('[Schedule Auto-Play] 💡 Keyframes data:', schedule.keyframes);
                                console.log('[Schedule Auto-Play] 🔁 Loop count:', schedule.loop_count || 0);
                                console.log('[Schedule Auto-Play] ⏱️ Duration:', schedule.duration || 0, 'seconds');
                                
                                // NEW: Use loop-aware function
                                const loopCount = schedule.loop_count || 0;
                                const duration = schedule.duration || 0;
                                playShowWithLoop(schedule.keyframes, duration, loopCount);
                            } else {
                                console.error('[Schedule Auto-Play] ❌ NO KEYFRAMES! Schedule ID:', schedule.id);
                            }
                            
                            // 2. Start AUDIO IMMEDIATELY (no delay - play together with lights!)
                            if (schedule.audio_file) {
                                console.log('[Schedule Auto-Play] 🎵 Audio file:', schedule.audio_file);
                                console.log('[Schedule Auto-Play] 🎵 Checking for preloaded audio...');
                                const preloadKey = `preload_${schedule.id}`;
                                const preloadedAudio = window[preloadKey];
                                
                                if (preloadedAudio) {
                                    console.log(`[Schedule Auto-Play] 🎵 Using PRELOADED audio (readyState=${preloadedAudio.readyState})`);
                                    console.log(`[Schedule Auto-Play] 🎵 Preloaded audio src:`, preloadedAudio.src);
                                    playPreloadedAudioInstant(preloadedAudio);
                                } else {
                                    let audioUrl = schedule.audio_file;
                                    
                                    // NORMALIZE URL: Convert to FAST API route
                                    const filename = audioUrl.split('/').pop();
                                    audioUrl = `/api/audio/${filename}`;
                                    
                                    console.log('[Schedule Auto-Play] 🎵 No preload found, loading on-demand');
                                    console.log('[Schedule Auto-Play] 🎵 Audio URL (FAST API):', audioUrl);
                                    playAudioSimple(audioUrl);
                                }
                                
                                // Cleanup preload reference
                                if (window[preloadKey]) {
                                    delete window[preloadKey];
                                }
                            } else {
                                console.error('[Schedule Auto-Play] ❌ NO AUDIO FILE! Schedule ID:', schedule.id);
                            }
                            
                            // 3. Mark as playing (fire and forget)
                            markScheduleAsPlaying(schedule.id).catch(() => {});
                            
                            // 4. Notification
                            showPlayingNotification(schedule.show_name);
                            
                            // Cleanup after 2 minutes
                            setTimeout(() => window.playedSchedules.delete(scheduleKey), 120000);
                            
                        }, diffSeconds * 1000); // Wait exact milliseconds
                    }
                    
                } else {
                    // We're AT or PAST the scheduled time - PLAY NOW
                    console.log(`[Schedule Auto-Play] 🎬 PLAYING NOW: "${schedule.show_name}" (diff: ${diffSeconds}s)`);
                    console.log(`[Schedule Auto-Play] 🔍 Schedule data:`, schedule);
                    
                    window.playedSchedules.add(scheduleKey);
                    
                    // 1. Start LIGHTS FIRST
                    if (schedule.keyframes && schedule.keyframes.length > 0) {
                        console.log('[Schedule Auto-Play] 💡 Starting LIGHTS:', schedule.keyframes.length, 'keyframes');
                        console.log('[Schedule Auto-Play] 💡 Keyframes data:', schedule.keyframes);
                        console.log('[Schedule Auto-Play] 🔁 Loop count:', schedule.loop_count || 0);
                        console.log('[Schedule Auto-Play] ⏱️ Duration:', schedule.duration || 0, 'seconds');
                        
                        // NEW: Use loop-aware function
                        const loopCount = schedule.loop_count || 0;
                        const duration = schedule.duration || 0;
                        playShowWithLoop(schedule.keyframes, duration, loopCount);
                    } else {
                        console.error('[Schedule Auto-Play] ❌ NO KEYFRAMES! Schedule ID:', schedule.id);
                    }
                    
                    // 2. Start AUDIO
                    if (schedule.audio_file) {
                        console.log('[Schedule Auto-Play] 🎵 Audio file:', schedule.audio_file);
                        const preloadKey = `preload_${schedule.id}`;
                        const preloadedAudio = window[preloadKey];
                        
                        if (preloadedAudio) {
                            console.log('[Schedule Auto-Play] 🎵 Using PRELOADED audio');
                            playPreloadedAudioInstant(preloadedAudio);
                        } else {
                            let audioUrl = schedule.audio_file;
                            
                            // NORMALIZE URL: Convert to FAST API route
                            const filename = audioUrl.split('/').pop();
                            audioUrl = `/api/audio/${filename}`;
                            
                            console.log('[Schedule Auto-Play] 🎵 Audio URL (FAST API):', audioUrl);
                            playAudioSimple(audioUrl);
                        }
                        
                        if (window[preloadKey]) {
                            delete window[preloadKey];
                        }
                    } else {
                        console.error('[Schedule Auto-Play] ❌ NO AUDIO FILE! Schedule ID:', schedule.id);
                    }
                    
                    // 3. Mark as playing
                    markScheduleAsPlaying(schedule.id).catch(() => {});
                    
                    // 4. Notification
                    showPlayingNotification(schedule.show_name);
                    
                    // Cleanup
                    setTimeout(() => window.playedSchedules.delete(scheduleKey), 120000);
                }
            } else {
                // OUTSIDE timing window - log why it was skipped
                if (diffSeconds < -60) {
                    console.warn(`[Schedule Auto-Play] ⏭️ SKIPPED: "${schedule.show_name}" too old (${diffSeconds}s past)`);
                } else if (diffSeconds > 30) {
                    // Too far in future, don't log (will log when closer)
                }
            }
        }
    } catch (error) {
        console.error('[Schedule Auto-Play] ❌ ERROR:', error);
        console.error('[Schedule Auto-Play] This might be a network/Livewire error');
    }
}

// ===================================================================
// BULLETPROOF LIGHT PLAYBACK - GUARANTEED TO WORK
// ===================================================================
// NEW: Play show with loop support
// ===================================================================
function playShowWithLoop(keyframes, duration, loopCount) {
    console.log('[🔁 LOOP] Starting show with loop_count:', loopCount);
    console.log('[🔁 LOOP] Duration:', duration, 'seconds');
    console.log('[🔁 LOOP] Keyframes:', keyframes.length);
    
    if (loopCount === 0) {
        // No loop - play once
        console.log('[🔁 LOOP] No loop - playing once');
        playLightKeyframesBulletproof(keyframes);
    } else if (loopCount === -1) {
        // Loop forever
        console.log('[🔁 LOOP] Loop FOREVER - will repeat until manually stopped');
        
        function playLoop() {
            playLightKeyframesBulletproof(keyframes);
            // Schedule next loop after duration ends
            const loopTimeout = setTimeout(playLoop, duration * 1000);
            // Store timeout ID so it can be stopped
            window.currentLoopTimeout = loopTimeout;
        }
        
        playLoop(); // Start first loop
    } else {
        // Loop N times (loopCount = 1 means play 2x total)
        const totalPlays = loopCount + 1;
        console.log(`[🔁 LOOP] Loop ${loopCount}x - will play ${totalPlays}x total`);
        
        let playCount = 0;
        
        function playLoop() {
            playCount++;
            console.log(`[🔁 LOOP] Play #${playCount} of ${totalPlays}`);
            playLightKeyframesBulletproof(keyframes);
            
            if (playCount < totalPlays) {
                // Schedule next loop
                setTimeout(playLoop, duration * 1000);
            } else {
                console.log('[🔁 LOOP] ✅ All loops completed!');
            }
        }
        
        playLoop(); // Start first loop
    }
}

// Stop current loop (for loop forever)
function stopCurrentLoop() {
    if (window.currentLoopTimeout) {
        clearTimeout(window.currentLoopTimeout);
        console.log('[🔁 LOOP] Stopped forever loop');
    }
}

// ===================================================================
// This function MUST work even if audio, Livewire, or network fails
// Direct ESP32 communication, no dependencies

function playLightKeyframesBulletproof(keyframes) {
    const esp32Ip = '<?php echo e(config("esp32.ip", "192.168.1.10")); ?>'; // Updated default to match .env
    
    console.log('[💡 LIGHTS] ESP32 IP:', esp32Ip);
    console.log('[💡 LIGHTS] Playing', keyframes.length, 'keyframes');
    console.log('[💡 LIGHTS] This will work even if audio fails!');
    
    // CRITICAL: Test ESP32 connection first
    fetch(`http://${esp32Ip}/api/status`, {
        method: 'GET',
        mode: 'no-cors'
    }).then(() => {
        console.log('[💡 LIGHTS] ✅ ESP32 is ONLINE');
    }).catch((err) => {
        console.error('[💡 LIGHTS] ❌ ESP32 OFFLINE or UNREACHABLE!', err);
        console.error('[💡 LIGHTS] ❌ Check IP:', esp32Ip);
    });
    
    keyframes.forEach((keyframe, index) => {
        setTimeout(() => {
            const timeStr = (keyframe.timestamp / 1000).toFixed(1) + 's';
            
            if (keyframe.type === 'effect') {
                // CHECK FOR CUSTOM RGB EFFECTS FIRST
                if (keyframe.data.is_custom && keyframe.data.rgb_r !== undefined) {
                    const brightness = keyframe.data.brightness || 100;
                    const speed = keyframe.data.speed || 50;
                    const decoder = keyframe.decoder_id || 1;  // NEW: Get decoder
                    const channelId = keyframe.channel_id || 1;
                    
                    const targetR = Math.round(keyframe.data.rgb_r * (brightness / 100));
                    const targetG = Math.round(keyframe.data.rgb_g * (brightness / 100));
                    const targetB = Math.round(keyframe.data.rgb_b * (brightness / 100));
                    const fadeDuration = Math.round((100 - speed) * 40);
                    
                    console.log(`[💡 LIGHTS] ${timeStr} - CUSTOM RGB Decoder ${decoder} Channel ${channelId}: RGB(${targetR},${targetG},${targetB})`);
                    
                    // Stop effect for this channel only
                    fetch(`http://${esp32Ip}/api/effect/stop`, {
                        method: 'POST',
                        mode: 'no-cors',
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({decoder: decoder, channel: channelId})
                    }).catch(() => {});
                    
                    if (fadeDuration > 100) {
                        // Use fade with decoder+channel
                        fadeToRGBChannelWithDecoder(targetR, targetG, targetB, fadeDuration, decoder, channelId, esp32Ip);
                    } else {
                        fetch(`http://${esp32Ip}/api/channel/color`, {
                            method: 'POST',
                            mode: 'no-cors',
                            headers: {'Content-Type': 'application/json'},
                            body: JSON.stringify({decoder: decoder, channel: channelId, r: targetR, g: targetG, b: targetB})
                        }).catch(() => {});
                    }
                    
                } else {
                    // STANDARD BUILT-IN EFFECTS (1-9)
                    const effectId = keyframe.data.effect_id || 1;
                    const speed = keyframe.data.speed || 50;
                    const brightness = keyframe.data.brightness || 100;
                    const decoder = keyframe.decoder_id || 1;  // CRITICAL: Get decoder
                    const channel = keyframe.channel_id || 1;  // CRITICAL: Get channel
                    
                    console.log(`[💡 LIGHTS] ${timeStr} - Effect ${effectId}, Decoder ${decoder}, Channel ${channel}, speed=${speed}%, brightness=${brightness}%`);
                    
                    // Fire all commands with logging
                    fetch(`http://${esp32Ip}/api/effect/speed`, {
                        method: 'POST',
                        mode: 'cors',  // Changed from no-cors to see errors
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({speed: speed})
                    }).then(() => {
                        console.log(`[💡 LIGHTS] ✅ Speed set to ${speed}%`);
                    }).catch((err) => {
                        console.error(`[💡 LIGHTS] ❌ Failed to set speed:`, err);
                    });
                    
                    fetch(`http://${esp32Ip}/api/effect/brightness`, {
                        method: 'POST',
                        mode: 'cors',  // Changed from no-cors
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({brightness: brightness})
                    }).then(() => {
                        console.log(`[💡 LIGHTS] ✅ Brightness set to ${brightness}%`);
                    }).catch((err) => {
                        console.error(`[💡 LIGHTS] ❌ Failed to set brightness:`, err);
                    });
                    
                    fetch(`http://${esp32Ip}/api/effect/start`, {
                        method: 'POST',
                        mode: 'cors',  // Changed from no-cors
                        headers: {'Content-Type': 'application/json'},
                        body: JSON.stringify({
                            effect: effectId,
                            decoder: decoder,
                            channel: channel
                        })
                    }).then(() => {
                        console.log(`[💡 LIGHTS] ✅ Effect ${effectId} started on Decoder ${decoder} Channel ${channel}`);
                    }).catch((err) => {
                        console.error(`[💡 LIGHTS] ❌ Failed to start effect:`, err);
                    });
                }
                
            } else if (keyframe.type === 'led') {
                const r = keyframe.data.red || 0;
                const g = keyframe.data.green || 0;
                const b = keyframe.data.blue || 0;
                const decoder = keyframe.decoder_id || 1;  // NEW: Get decoder
                const channel = keyframe.channel_id || 1;  // NEW: Get channel
                
                console.log(`[💡 LIGHTS] ${timeStr} - LED RGB(${r},${g},${b}) Decoder ${decoder} Channel ${channel}`);
                
                fetch(`http://${esp32Ip}/api/effect/stop`, {method: 'POST', mode: 'no-cors'}).catch(() => {});
                
                // Set LED color on specific decoder and channel (not hardcoded 1-4)
                fetch(`http://${esp32Ip}/api/channel/color`, {
                    method: 'POST',
                    mode: 'no-cors',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({decoder: decoder, channel: channel, r: r, g: g, b: b})
                }).catch(() => {});
                
            } else if (keyframe.type === 'pump') {
                const pumpId = keyframe.data.pump_id || 1;
                const pumpSpeed = keyframe.data.speed || 0;
                const decoder = keyframe.decoder_id || 1;
                const channel = keyframe.channel_id || pumpId; // Fallback to pump_id for old data
                
                // Convert percent (0-100) to DMX value (0-255)
                const dmxSpeed = Math.round((pumpSpeed / 100) * 255);
                
                console.log(`[💡 LIGHTS] ${timeStr} - Pump ${channel} (Decoder ${decoder}) at ${pumpSpeed}% → DMX ${dmxSpeed}/255`);
                
                fetch(`http://${esp32Ip}/api/pump/control`, {
                    method: 'POST',
                    mode: 'no-cors',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({
                        pump_id: pumpId,
                        speed: dmxSpeed,
                        decoder: decoder,
                        channel: channel
                    })
                }).catch(() => {});
                
            } else if (keyframe.type === 'effect_off') {
                // NEW: Turn off specific channel
                const decoder = keyframe.decoder_id || 1;
                const channel = keyframe.channel_id || 1;
                
                console.log(`[💡 LIGHTS] ${timeStr} - Turn OFF Channel ${channel} (Decoder ${decoder})`);
                
                fetch(`http://${esp32Ip}/api/channel/off`, {
                    method: 'POST',
                    mode: 'no-cors',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({decoder: decoder, channel: channel})
                }).catch(() => {});
            }
        }, keyframe.timestamp);
    });
    
    console.log('[💡 LIGHTS] ✅ All', keyframes.length, 'commands scheduled successfully!');
}

// RGB fade for specific channel
function fadeToRGBChannel(targetR, targetG, targetB, duration, channelId, esp32Ip) {
    const steps = Math.max(10, Math.floor(duration / 50));
    const stepDuration = duration / steps;
    
    for (let i = 0; i <= steps; i++) {
        setTimeout(() => {
            const progress = i / steps;
            const r = Math.round(targetR * progress);
            const g = Math.round(targetG * progress);
            const b = Math.round(targetB * progress);
            
            fetch(`http://${esp32Ip}/api/channel/color`, {
                method: 'POST',
                mode: 'no-cors',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({channel: channelId, r: r, g: g, b: b})
            }).catch(() => {});
        }, i * stepDuration);
    }
}

// RGB fade with decoder support (for custom effects)
function fadeToRGBChannelWithDecoder(targetR, targetG, targetB, duration, decoder, channelId, esp32Ip) {
    const steps = Math.max(10, Math.floor(duration / 50));
    const stepDuration = duration / steps;
    
    for (let i = 0; i <= steps; i++) {
        setTimeout(() => {
            const progress = i / steps;
            const r = Math.round(targetR * progress);
            const g = Math.round(targetG * progress);
            const b = Math.round(targetB * progress);
            
            fetch(`http://${esp32Ip}/api/channel/color`, {
                method: 'POST',
                mode: 'no-cors',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({decoder: decoder, channel: channelId, r: r, g: g, b: b})
            }).catch(() => {});
        }, i * stepDuration);
    }
}

// ===================================================================
// PLAY PRELOADED AUDIO INSTANTLY - NO LOADING TIME!
// ===================================================================

function playPreloadedAudioInstant(preloadedAudio) {
    console.log('[🎵 AUDIO] Playing PRELOADED audio (instant!)');
    console.log('[🎵 AUDIO] ReadyState:', preloadedAudio.readyState, '(4=FULLY LOADED)');
    
    // CRITICAL: Check if already tried to wait
    if (preloadedAudio._waitingForLoad) {
        console.error('[🎵 AUDIO] ❌ Already waiting for load - SKIP to prevent infinite loop');
        return;
    }
    
    // CRITICAL: If audio not ready yet, wait for it!
    if (preloadedAudio.readyState < 3) {
        console.warn('[🎵 AUDIO] ⚠️ Audio NOT READY yet (readyState=' + preloadedAudio.readyState + ')');
        console.warn('[🎵 AUDIO] ⏳ Waiting for audio to load...');
        
        // Mark as waiting
        preloadedAudio._waitingForLoad = true;
        
        showAudioStatusNotification('⏳ Waiting for audio to load...', 'warning');
        
        // Wait for canplay event
        const playWhenReady = () => {
            console.log('[🎵 AUDIO] ✅ Audio now ready! ReadyState:', preloadedAudio.readyState);
            preloadedAudio._waitingForLoad = false; // Reset flag
            playPreloadedAudioInstant(preloadedAudio); // Recursive call when ready
        };
        
        preloadedAudio.addEventListener('canplay', playWhenReady, {once: true});
        
        // Timeout: Force play after 5 seconds (reduced from 10s)
        setTimeout(() => {
            if (preloadedAudio.readyState < 3) {
                console.error('[🎵 AUDIO] ⏰ Timeout after 5s! Audio still not ready (readyState=' + preloadedAudio.readyState + ')');
                console.error('[🎵 AUDIO] ❌ GIVING UP - Audio file might not exist or network error');
                preloadedAudio.removeEventListener('canplay', playWhenReady);
                showAudioStatusNotification('❌ Audio load failed! File might not exist', 'error');
                // Don't retry - give up
            }
        }, 5000);
        
        return; // Exit, will play when ready
    }
    
    // Audio ready - continue with playback
    preloadedAudio._waitingForLoad = false; // Ensure flag is reset
    
    // Clean up any other audio (skip if preloaded has no ID yet)
    if (preloadedAudio.id) {
        document.querySelectorAll('audio').forEach(a => {
            if (a.id !== preloadedAudio.id) {
                a.pause();
                a.src = '';
                a.remove();
            }
        });
    } else {
        // Clean up all audio except this one
        document.querySelectorAll('audio').forEach(a => {
            if (a !== preloadedAudio) {
                a.pause();
                a.src = '';
                a.remove();
            }
        });
    }
    
    // Set as main player
    preloadedAudio.id = 'schedule-audio-player';
    preloadedAudio.currentTime = 0;
    preloadedAudio.volume = 1.0;
    
    // AUTO TURN OFF when audio ends
    preloadedAudio.addEventListener('ended', () => {
        console.log('[🎵 AUDIO] Audio finished - turning off all lights');
        turnOffAllLights();
    }, {once: true});
    
    // Play immediately (should be instant since already loaded)
    const playPromise = preloadedAudio.play();
    
    if (playPromise !== undefined) {
        playPromise
            .then(() => {
                console.log('[🎵 AUDIO] ✅ Playing successfully (instant!)');
                console.log('[🎵 AUDIO] ✅ Current time:', preloadedAudio.currentTime);
                console.log('[🎵 AUDIO] ✅ Duration:', preloadedAudio.duration);
                console.log('[🎵 AUDIO] ✅ Paused:', preloadedAudio.paused);
                
                // Show success notification
                showAudioStatusNotification('✅ Audio playing!', 'success');
            })
            .catch((error) => {
                console.error('[🎵 AUDIO] ❌ PLAYBACK FAILED!');
                console.error('[🎵 AUDIO] Error name:', error.name);
                console.error('[🎵 AUDIO] Error message:', error.message);
                console.error('[🎵 AUDIO] Full error:', error);
                
                if (error.name === 'NotAllowedError') {
                    console.error('[🎵 AUDIO] ⚠️ BROWSER BLOCKED AUTOPLAY!');
                    console.error('[🎵 AUDIO] 💡 User needs to click "Enable Audio Autoplay" button');
                    
                    // Show BIG RED notification
                    showAudioStatusNotification('❌ Audio BLOCKED! Click "Aktifkan Audio" button above!', 'error');
                    
                    // Make the banner visible if it was hidden
                    const banner = document.getElementById('enable-audio-banner');
                    if (banner) {
                        banner.style.display = 'block';
                    }
                } else {
                    console.error('[🎵 AUDIO] ⚠️ Unknown error:', error.name);
                    showAudioStatusNotification('⚠️ Audio error: ' + error.name, 'warning');
                }
            });
    } else {
        console.error('[🎵 AUDIO] ❌ play() returned undefined - browser does not support promises');
        showAudioStatusNotification('⚠️ Browser compatibility issue', 'warning');
    }
}

// NEW: Show audio status notification
function showAudioStatusNotification(message, type) {
    // Remove existing audio status notification
    const existing = document.getElementById('audio-status-notification');
    if (existing) existing.remove();
    
    const notif = document.createElement('div');
    notif.id = 'audio-status-notification';
    
    let bgColor = '#1f2937'; // default gray
    if (type === 'success') bgColor = '#15803d'; // green
    if (type === 'error') bgColor = '#b91c1c'; // red
    if (type === 'warning') bgColor = '#ea580c'; // orange
    
    notif.innerHTML = `
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="font-weight:600;font-size:14px;">${message}</div>
        </div>
    `;
    notif.style.cssText = `position:fixed;top:80px;right:20px;background:${bgColor};color:white;padding:15px 20px;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.5);z-index:9999;font-family:system-ui;max-width:400px;animation:slideInRight 0.3s ease-out;`;
    
    document.body.appendChild(notif);
    
    // Auto-remove after 5 seconds (or 10 for errors)
    const timeout = type === 'error' ? 10000 : 5000;
    setTimeout(() => {
        if (notif) notif.remove();
    }, timeout);
}

// ===================================================================
// SMART AUDIO PLAYBACK - WAIT UNTIL READY, THEN PLAY
// ===================================================================

function playAudioSimple(audioUrl) {
    console.log('[🎵 AUDIO] Starting playback:', audioUrl);
    
    // Remove ALL existing audio elements (cleanup)
    document.querySelectorAll('audio').forEach(a => {
        a.pause();
        a.src = '';
        a.remove();
    });
    console.log('[🎵 AUDIO] Cleaned up old audio players');
    
    // Create new audio element
    const audio = document.createElement('audio');
    audio.id = 'schedule-audio-player';
    audio.src = audioUrl;
    audio.volume = 1.0;
    audio.preload = 'auto';
    audio.style.display = 'none';
    document.body.appendChild(audio);
    console.log('[🎵 AUDIO] Audio element created');
    
    let playAttempted = false;
    let loadTimeout;
    
    const attemptPlay = () => {
        if (playAttempted) return;
        playAttempted = true;
        
        console.log('[🎵 AUDIO] Attempting play... readyState:', audio.readyState);
        const playPromise = audio.play();
        
        if (playPromise !== undefined) {
            playPromise
                .then(() => {
                    console.log('[🎵 AUDIO] ✅ Playing successfully!');
                    console.log('[🎵 AUDIO] ✅ Current time:', audio.currentTime);
                    console.log('[🎵 AUDIO] ✅ Duration:', audio.duration);
                    console.log('[🎵 AUDIO] ✅ Paused:', audio.paused);
                    clearTimeout(loadTimeout);
                    
                    showAudioStatusNotification('✅ Audio playing!', 'success');
                    
                    // AUTO TURN OFF when audio ends
                    audio.addEventListener('ended', () => {
                        console.log('[🎵 AUDIO] Audio finished - turning off all lights');
                        turnOffAllLights();
                    }, {once: true});
                })
                .catch((error) => {
                    console.error('[🎵 AUDIO] ❌ PLAYBACK FAILED!');
                    console.error('[🎵 AUDIO] Error name:', error.name);
                    console.error('[🎵 AUDIO] Error message:', error.message);
                    
                    if (error.name === 'NotAllowedError') {
                        console.error('[🎵 AUDIO] ⚠️ BROWSER BLOCKED AUTOPLAY!');
                        console.error('[🎵 AUDIO] 💡 User needs to click "Enable Audio Autoplay" button');
                        
                        showAudioStatusNotification('❌ Audio BLOCKED! Click "Aktifkan Audio" button above!', 'error');
                        
                        // Make the banner visible if it was hidden
                        const banner = document.getElementById('enable-audio-banner');
                        if (banner) {
                            banner.style.display = 'block';
                        }
                    } else if (error.name === 'NotSupportedError') {
                        console.error('[🎵 AUDIO] ❌ Audio format not supported');
                        showAudioStatusNotification('❌ Audio format not supported', 'error');
                    } else {
                        console.error('[🎵 AUDIO] ❌ Unknown error:', error);
                        showAudioStatusNotification('❌ Audio error: ' + error.name, 'error');
                    }
                });
        } else {
            console.error('[🎵 AUDIO] ❌ play() returned undefined - browser does not support promises');
            showAudioStatusNotification('⚠️ Browser compatibility issue', 'warning');
        }
    };
    
    // STRATEGY 1: Wait for enough data to play smoothly
    audio.addEventListener('canplaythrough', () => {
        console.log('[🎵 AUDIO] ✅ Audio fully loaded and ready!');
        attemptPlay();
    }, {once: true});
    
    // STRATEGY 2: If file takes too long, play when some data is available
    audio.addEventListener('canplay', () => {
        if (!playAttempted) {
            console.log('[🎵 AUDIO] Enough data loaded, playing now...');
            attemptPlay();
        }
    }, {once: true});
    
    // STRATEGY 3: Absolute timeout - force play after 10 seconds max (for large files)
    loadTimeout = setTimeout(() => {
        if (!playAttempted) {
            console.warn('[🎵 AUDIO] ⏰ Timeout after 10s, forcing play...');
            attemptPlay();
        }
    }, 10000);
    
    // Handle loading errors
    audio.addEventListener('error', (e) => {
        console.error('[🎵 AUDIO] ❌ Loading error:', audio.error);
        clearTimeout(loadTimeout);
    });
    
    // Start loading
    audio.load();
    console.log('[🎵 AUDIO] Loading started... (waiting for ready)');
}

// Turn off all lights when show ends
function turnOffAllLights() {
    const esp32Ip = '<?php echo e(config("esp32.ip", "192.168.43.161")); ?>';
    
    console.log('[💡 LIGHTS] Turning off all lights...');
    
    // Stop all effects
    fetch(`http://${esp32Ip}/api/effect/stop`, {
        method: 'POST',
        mode: 'no-cors'
    }).catch(() => {});
    
    // Set all channels to black (off)
    for (let channel = 1; channel <= 4; channel++) {
        fetch(`http://${esp32Ip}/api/channel/color`, {
            method: 'POST',
            mode: 'no-cors',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({channel: channel, r: 0, g: 0, b: 0})
        }).catch(() => {});
    }
    
    console.log('[💡 LIGHTS] ✅ All lights turned off');
}

// Mark schedule as playing (fire and forget)
async function markScheduleAsPlaying(scheduleId) {
    try {
        await fetch(`/api/schedule/${scheduleId}/playing`, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>',
                'Content-Type': 'application/json'
            }
        });
        console.log('[API] Schedule', scheduleId, 'marked as playing');
    } catch (error) {
        console.warn('[API] Failed to mark schedule as playing (non-critical):', error.message);
    }
}

// Show notification
function showPlayingNotification(showName) {
    console.log('[Notification] Playing:', showName);
    
    if (typeof Livewire !== 'undefined') {
        Livewire.dispatch('success', {message: `🎵 ${showName}`});
    }
    
    // Also show visual notification
    const notif = document.createElement('div');
    notif.innerHTML = `
        <div style="display:flex;align-items:center;gap:12px;">
            <div style="width:40px;height:40px;background:#10b981;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;">▶️</div>
            <div>
                <div style="font-weight:600;font-size:14px;">Now Playing</div>
                <div style="font-size:12px;opacity:0.9;">${showName}</div>
            </div>
        </div>
    `;
    notif.style.cssText = 'position:fixed;top:20px;right:20px;background:#1f2937;color:white;padding:15px 20px;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.5);z-index:9999;font-family:system-ui;max-width:300px;';
    document.body.appendChild(notif);
    
    setTimeout(() => {
        notif.style.opacity = '0';
        notif.style.transition = 'opacity 0.5s';
        setTimeout(() => notif.remove(), 500);
    }, 5000);
}

// ===================================================================
// OLD FUNCTIONS - KEPT FOR COMPATIBILITY
// ===================================================================

function playScheduledShowFromBrowser(schedule) {
    console.log('[DEPRECATED] playScheduledShowFromBrowser called');
    // This should not be called anymore, but kept for safety
}

// OLD FUNCTIONS - REMOVED (deprecated)
function playPreloadedAudio(preloadedElement) {
    console.log('[DEPRECATED] playPreloadedAudio - no longer used');
}

function playAudioDirect(audioUrl) {
    console.log('[DEPRECATED] playAudioDirect - using playAudioSimple instead');
    playAudioSimple(audioUrl);
}
function playLightKeyframes(keyframes) {
    console.log('[DEPRECATED] playLightKeyframes - using playLightKeyframesBulletproof instead');
    playLightKeyframesBulletproof(keyframes);
}

// OLD fade functions kept for compatibility
function fadeToRGBSchedule(targetR, targetG, targetB, duration, esp32Ip) {
    console.log('[DEPRECATED] fadeToRGBSchedule');
}

function fadeToRGBScheduleChannel(targetR, targetG, targetB, duration, channelId, esp32Ip) {
    console.log('[DEPRECATED] fadeToRGBScheduleChannel - using fadeToRGBChannel instead');
    fadeToRGBChannel(targetR, targetG, targetB, duration, channelId, esp32Ip);
}

// ===================================================================
// AUDIO AUTOPLAY ENABLER - One-time permission
// ===================================================================

// Check if audio permission already granted
function checkAudioPermission() {
    const audioEnabled = localStorage.getItem('audioAutoplayEnabled');
    
    if (audioEnabled === 'true') {
        console.log('[Audio] ✅ Audio autoplay already enabled');
        return true;
    }
    
    // Show banner if not enabled yet
    console.log('[Audio] ⚠️ Audio autoplay not enabled yet, showing banner');
    const banner = document.getElementById('enable-audio-banner');
    if (banner) {
        banner.style.display = 'block';
    }
    return false;
}

// Enable audio autoplay - play silent audio to unlock
function enableAudioAutoplay() {
    console.log('[Audio] 🎵 Enabling audio autoplay...');
    
    try {
        // Use simpler base64 audio that's more compatible
        const silentAudio = new Audio('data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAAABkYXRhAgAAAAEA');
        silentAudio.volume = 0.01;
        
        const playPromise = silentAudio.play();
        
        if (playPromise !== undefined) {
            playPromise.then(() => {
                console.log('[Audio] ✅ Audio context unlocked successfully!');
                
                // Save to localStorage - permission persists
                localStorage.setItem('audioAutoplayEnabled', 'true');
                
                // Hide banner with animation
                const banner = document.getElementById('enable-audio-banner');
                const btn = document.getElementById('enable-audio-btn');
                
                if (btn) {
                    btn.innerHTML = `
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span>Berhasil!</span>
                    `;
                    btn.style.background = '#10b981';
                    btn.style.color = 'white';
                }
                
                setTimeout(() => {
                    if (banner) {
                        banner.style.transition = 'opacity 0.5s ease-out, transform 0.5s ease-out';
                        banner.style.opacity = '0';
                        banner.style.transform = 'scale(0.95)';
                        
                        setTimeout(() => {
                            banner.style.display = 'none';
                        }, 500);
                    }
                    
                    // Show success notification
                    if (typeof Livewire !== 'undefined') {
                        Livewire.dispatch('success', {
                            message: '✅ Audio auto-play ENABLED! Sekarang schedule akan auto-play dengan audio.'
                        });
                    }
                }, 1000);
                
            }).catch(error => {
                console.error('[Audio] ❌ Failed to enable audio:', error);
                
                // More helpful error message
                const banner = document.getElementById('enable-audio-banner');
                if (banner) {
                    banner.innerHTML = `
                        <div style="display:flex;align-items:center;gap:12px;width:100%;">
                            <div style="width:40px;height:40px;background:#ef4444;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:20px;">❌</div>
                            <div style="flex:1;">
                                <div style="font-weight:600;font-size:16px;color:white;margin-bottom:4px;">Browser Blocking Audio</div>
                                <div style="font-size:14px;color:#fef3c7;">Gunakan START_SHOW_MANAGER.bat untuk enable audio autoplay, atau biarkan lampu saja yang auto-play.</div>
                            </div>
                            <button onclick="document.getElementById('enable-audio-banner').style.display='none'" style="background:white;color:#ef4444;padding:8px 16px;border-radius:8px;font-weight:600;cursor:pointer;border:none;">OK</button>
                        </div>
                    `;
                    banner.style.background = 'linear-gradient(to right, #ef4444, #dc2626)';
                }
                
                // Save that user tried (don't show banner again)
                localStorage.setItem('audioAutoplayAttempted', 'true');
            });
        } else {
            throw new Error('Browser does not support audio play()');
        }
    } catch (error) {
        console.error('[Audio] ❌ Exception:', error);
        alert('Browser tidak support audio autoplay. Gunakan START_SHOW_MANAGER.bat atau biarkan lampu saja yang auto-play.');
    }
}

// Initialize
document.addEventListener('DOMContentLoaded', function() {
    // Check audio permission on page load
    checkAudioPermission();
    
    startScheduleAutoCheck();
});

// Schedule Modal Functions
function openScheduleModal(showId, showName) {
    console.log('[Schedule Modal] Opening for show:', showId, showName);
    document.getElementById('schedule-show-id-input').value = showId;
    document.getElementById('schedule-show-name-input').value = showName;
    
    // Set default date & time
    const now = new Date();
    const dateStr = now.toISOString().split('T')[0];
    const timeStr = now.toTimeString().split(' ')[0].substring(0, 5);
    
    document.getElementById('schedule-date-input').value = dateStr;
    document.getElementById('schedule-time-input').value = timeStr;
    
    // Show modal
    document.getElementById('schedule-modal-wrapper').style.display = 'flex';
}

function closeScheduleModal() {
    console.log('[Schedule Modal] Closing');
    document.getElementById('schedule-modal-wrapper').style.display = 'none';
}

function submitScheduleModal() {
    const showId = document.getElementById('schedule-show-id-input').value;
    const date = document.getElementById('schedule-date-input').value;
    const time = document.getElementById('schedule-time-input').value;
    
    console.log('[Schedule Modal] Submitting:', { showId, date, time });
    
    if (!showId || !date || !time) {
        alert('Please fill all fields');
        return;
    }
    
    // Call Livewire method
    if (typeof Livewire !== 'undefined' && typeof window.Livewire.find('<?php echo e($_instance->getId()); ?>') !== 'undefined') {
        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('scheduleShow', showId, date, time)
            .then(() => {
                console.log('[Schedule Modal] ✅ Schedule created');
                closeScheduleModal();
                
                // Update counter
                const counter = document.querySelector(`[data-schedule-counter="${showId}"]`);
                if (counter) {
                    counter.textContent = parseInt(counter.textContent) + 1;
                }
            })
            .catch(error => {
                console.error('[Schedule Modal] ❌ Error:', error);
                alert('Failed to create schedule: ' + error.message);
            });
    } else {
        console.error('[Schedule Modal] Livewire not available');
        alert('System error: Livewire not loaded');
    }
}

// Cleanup
document.addEventListener('beforeunload', function() {
    if (window.scheduleCheckInterval) {
        clearInterval(window.scheduleCheckInterval);
    }
});

// Restart on navigation
document.addEventListener('livewire:navigated', function() {
    if (window.scheduleCheckInterval) {
        clearInterval(window.scheduleCheckInterval);
    }
    startScheduleAutoCheck();
});

// Helper function to show big autoplay enable button
function showAutoplayButton(audioElement) {
    // Remove any existing button
    const existingBtn = document.getElementById('autoplay-enable-btn');
    if (existingBtn) existingBtn.remove();
    
    // Create BIG VISIBLE button
    const enableBtn = document.createElement('button');
    enableBtn.id = 'autoplay-enable-btn';
    enableBtn.innerHTML = '<div style="font-size:32px;margin-bottom:10px">🔊</div><div style="font-size:24px;font-weight:bold;margin-bottom:5px">KLIK UNTUK MAINKAN AUDIO</div><div style="font-size:16px;opacity:0.9">Browser memblokir autoplay</div>';
    enableBtn.style.cssText = 'position:fixed;top:50%;left:50%;transform:translate(-50%,-50%);z-index:999999;padding:40px 60px;background:linear-gradient(135deg,#ef4444,#dc2626);color:white;border:none;border-radius:24px;cursor:pointer;box-shadow:0 25px 70px rgba(0,0,0,0.6);font-family:system-ui;animation:autoplayPulse 1.5s ease-in-out infinite;';
    
    // Add pulse animation if not exists
    if (!document.getElementById('autoplay-animation-style')) {
        const style = document.createElement('style');
        style.id = 'autoplay-animation-style';
        style.textContent = '@keyframes autoplayPulse { 0%, 100% { transform: translate(-50%,-50%) scale(1); box-shadow: 0 25px 70px rgba(0,0,0,0.6); } 50% { transform: translate(-50%,-50%) scale(1.05); box-shadow: 0 30px 90px rgba(239,68,68,0.8); } }';
        document.head.appendChild(style);
    }
    
    document.body.appendChild(enableBtn);
    
    enableBtn.onclick = () => {
        console.log('[Autoplay] 🟢 User clicked enable button');
        audioElement.play()
            .then(() => {
                console.log('[Autoplay] ✅ Audio playing after user interaction');
                enableBtn.remove();
            })
            .catch(err => {
                console.error('[Autoplay] ❌ Still failed:', err);
                alert('Gagal memutar audio: ' + err.message);
            });
    };
}
</script>

<!-- Timer Show Modal -->
<div x-show="$wire.showTimerModal" 
     x-cloak
     class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
     @click.self="$wire.set('showTimerModal', false)">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-purple-600 to-pink-600 px-6 py-4">
            <h3 class="text-xl font-bold text-white flex items-center space-x-2">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span>Create Timer Show</span>
            </h3>
            <p class="text-purple-100 text-sm mt-1">Show without audio, manual duration</p>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Show Name *</label>
                <input type="text" 
                       wire:model="timerShowName" 
                       placeholder="Timer Show Name"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['timerShowName'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span> 
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Duration (seconds) *</label>
                <input type="number" 
                       wire:model="timerShowDuration" 
                       min="10" 
                       max="600" 
                       step="1"
                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition">
                <p class="text-xs text-gray-500 mt-1">
                    10 seconds to 10 minutes (<?php echo e(gmdate('i:s', $timerShowDuration)); ?> minutes)
                </p>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['timerShowDuration'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> 
                <span class="text-red-500 text-xs mt-1"><?php echo e($message); ?></span> 
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                <p class="text-sm text-purple-900 flex items-start space-x-2">
                    <svg class="w-5 h-5 text-purple-600 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"></path>
                    </svg>
                    <span>
                        <strong>Timer Show</strong> doesn't use audio. You manually set the duration and choreograph effects on a timeline.
                    </span>
                </p>
            </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-4 flex space-x-3">
            <button @click="$wire.set('showTimerModal', false)" 
                    class="flex-1 px-4 py-3 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-semibold transition">
                Cancel
            </button>
            <button wire:click="createTimerShow" 
                    class="flex-1 px-4 py-3 bg-gradient-to-r from-purple-600 to-pink-600 text-white rounded-lg hover:from-purple-700 hover:to-pink-700 font-semibold transition shadow-lg">
                Create & Edit
            </button>
        </div>
    </div>
</div>
</div><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\show-manager.blade.php ENDPATH**/ ?>