<style>
    @keyframes ripple {
        0% {
            transform: scale(0);
            opacity: 1;
        }
        100% {
            transform: scale(4);
            opacity: 0;
        }
    }

    @keyframes pulse-glow {
        0%, 100% {
            box-shadow: 0 0 20px rgba(102, 126, 234, 0.4);
        }
        50% {
            box-shadow: 0 0 40px rgba(102, 126, 234, 0.8);
        }
    }

    .show-button {
        position: relative;
        overflow: hidden;
    }

    .show-button::before {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        transform: translate(-50%, -50%);
        transition: width 0.6s, height 0.6s;
    }

    .show-button:active::before {
        width: 300px;
        height: 300px;
    }

    .show-button:active {
        animation: pulse-glow 0.3s ease-out;
    }
</style>

<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50">
    
    <!-- Top Navigation Bar -->
    <nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-3">
            <div class="flex items-center justify-between">
                <!-- Logo & Title -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600 flex items-center justify-center shadow-lg">
                        <span class="text-xl">🏛️</span>
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">
                            <span class="text-gray-900">MONAS</span>
                            <span class="text-blue-600">CONTROL</span>
                        </h1>
                        <p class="text-xs text-gray-500">Smart Fountain System</p>
                    </div>
                </div>

                <!-- Status Indicators -->
                <div class="flex items-center space-x-4">
                    <!-- Connection Status -->
                    <button wire:click="checkConnection" class="flex items-center space-x-2 px-3 py-2 bg-gray-50 hover:bg-gray-100 rounded-lg transition-colors">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected): ?>
                            <div class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-xs font-medium text-green-600">Connected</span>
                        <?php else: ?>
                            <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                            <span class="text-xs font-medium text-red-600">Disconnected</span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>

                    <!-- ESP32 IP -->
                    <div class="flex items-center space-x-2 px-3 py-2 bg-gray-100 rounded-lg">
                        <svg class="w-4 h-4 text-gray-600" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                        </svg>
                        <span class="text-xs font-medium text-gray-700"><?php echo e($esp32Ip); ?></span>
                    </div>

                    <!-- Clock -->
                    <div class="flex items-center space-x-2 text-gray-600 px-3 py-2 bg-gray-50 rounded-lg">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span class="text-xs font-medium" id="currentTime"><?php echo e(now()->format('H:i:s')); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-6 py-6">
        
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
            
            <!-- Left Side - Main Content (3 columns) -->
            <div class="lg:col-span-3 space-y-6">
                
                <!-- Hero Banner with Bigger Monas Photo -->
                <div class="relative rounded-2xl overflow-hidden shadow-2xl" style="height: 260px;">
                    <!-- Real Monas Background Image - BIGGER SIZE! -->
                    <div class="absolute inset-0 bg-gradient-to-br from-blue-900 to-indigo-900">
                        <img src="<?php echo e(asset('image/image copy 4.png')); ?>" 
                             alt="Monas Jakarta" 
                             class="w-full h-full"
                             style="object-fit: cover; object-position: center center; filter: brightness(0.95);">
                    </div>
                    
                    <!-- Subtle Gradient for Text Readability ONLY -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 via-black/20 to-transparent"></div>

                    <!-- Content -->
                    <div class="relative z-10 p-8 flex items-end justify-between h-full">
                        <div>
                            <div class="inline-block px-3 py-1.5 bg-blue-600/90 backdrop-blur-sm text-white text-sm font-semibold rounded-full mb-3 shadow-xl">
                                🏛️ MONAS JAKARTA
                            </div>
                            <h2 class="text-4xl font-black text-white mb-2 drop-shadow-2xl" style="text-shadow: 2px 2px 8px rgba(0,0,0,0.5);">
                                MONAS <span class="text-blue-300">CONTROL</span>
                            </h2>
                            <p class="text-white text-base font-medium drop-shadow-lg mb-1" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.5);">Control • Monitor • Manage</p>
                            <p class="text-blue-200 text-sm drop-shadow-lg" style="text-shadow: 1px 1px 4px rgba(0,0,0,0.5);">270 Channels | 9 Decoders</p>
                        </div>
                        
                        <!-- Connection Status Badge -->
                        <div class="bg-white/95 backdrop-blur-md rounded-xl p-4 shadow-xl border border-white/50">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected): ?>
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center shadow-lg animate-pulse">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-gray-900 font-bold text-sm">Connected</div>
                                        <div class="text-gray-600 text-xs"><?php echo e($esp32Ip); ?></div>
                                    </div>
                                </div>
                            <?php else: ?>
                                <div class="flex items-center space-x-3">
                                    <div class="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center shadow-lg">
                                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-gray-900 font-bold text-sm">Disconnected</div>
                                        <div class="text-gray-600 text-xs"><?php echo e($esp32Ip); ?></div>
                                    </div>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- SUPER COMPACT CONTROL PANEL -->
                <div class="bg-white rounded-xl p-4 shadow-lg">
                    
                    <!-- Auto-Sequence Section (ENHANCED) -->
                    <div class="mb-4 pb-4 border-b border-gray-200">
                        <div class="flex items-center justify-between mb-3">
                            <div class="flex items-center space-x-2">
                                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-purple-500 to-indigo-600 flex items-center justify-center shadow-md">
                                    <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM14 11a1 1 0 011 1v1h1a1 1 0 110 2h-1v1a1 1 0 11-2 0v-1h-1a1 1 0 110-2h1v-1a1 1 0 011-1z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-gray-900">Auto-Sequence</h3>
                                    <p class="text-xs text-gray-500">3 Shows • 5s Pause</p>
                                </div>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSequencePlaying): ?>
                                <span class="px-3 py-1 bg-gradient-to-r from-purple-500 to-indigo-600 text-white text-xs font-bold rounded-full animate-pulse shadow-lg">
                                    <?php echo e($sequenceState === 'show1' ? '▶ Show 1' : ($sequenceState === 'pause1' ? "⏸ Pause {$pauseRemaining}s" : ($sequenceState === 'show2' ? '▶ Show 2' : ($sequenceState === 'pause2' ? "⏸ Pause {$pauseRemaining}s" : '▶ Show 3')))); ?>

                                </span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>

                        <!-- Sequence Button (ENHANCED) -->
                        <button wire:click="startSequence" <?php if(!$isConnected || $isSequencePlaying): ?> disabled <?php endif; ?>
                                class="w-full bg-gradient-to-r from-purple-500 to-indigo-600 hover:from-purple-600 hover:to-indigo-700 disabled:from-gray-300 disabled:to-gray-400 text-white font-bold py-3 rounded-xl shadow-lg hover:shadow-xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <div class="flex items-center justify-center space-x-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-sm"><?php echo e($isSequencePlaying ? 'SEQUENCE RUNNING...' : 'START AUTO SEQUENCE'); ?></span>
                            </div>
                        </button>
                    </div>

                    <!-- Manual Controls (6 SHOWS - 2 ROWS!) -->
                    <div class="grid grid-cols-3 gap-3">
                        <!-- Show 1 -->
                        <button onclick="directStartShow1()" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="show-button group bg-gradient-to-br from-green-500 to-emerald-600 hover:from-green-600 hover:to-emerald-700 disabled:from-gray-300 disabled:to-gray-400 text-white rounded-xl p-5 shadow-lg hover:shadow-xl hover:scale-[1.03] active:scale-[0.97] transition-all duration-200 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <div class="flex flex-col items-center justify-center space-y-1">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mb-1 group-hover:bg-white/30 transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-bold">Show 1</div>
                                <div class="text-xs opacity-90 leading-tight">TANAH AIRKU</div>
                                <div class="text-xs opacity-75">3:11</div>
                            </div>
                        </button>

                        <!-- Show 2 -->
                        <button onclick="directStartShow2()" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="show-button group bg-gradient-to-br from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 disabled:from-gray-300 disabled:to-gray-400 text-white rounded-xl p-5 shadow-lg hover:shadow-xl hover:scale-[1.03] active:scale-[0.97] transition-all duration-200 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <div class="flex flex-col items-center justify-center space-y-1">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mb-1 group-hover:bg-white/30 transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-bold">Show 2</div>
                                <div class="text-xs opacity-90 leading-tight">BUNGONG JEUMPA</div>
                                <div class="text-xs opacity-75">3:09</div>
                            </div>
                        </button>

                        <!-- Show 3 -->
                        <button onclick="directStartShow3()" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="show-button group bg-gradient-to-br from-purple-500 to-pink-600 hover:from-purple-600 hover:to-pink-700 disabled:from-gray-300 disabled:to-gray-400 text-white rounded-xl p-5 shadow-lg hover:shadow-xl hover:scale-[1.03] active:scale-[0.97] transition-all duration-200 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <div class="flex flex-col items-center justify-center space-y-1">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mb-1 group-hover:bg-white/30 transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-bold">Show 3</div>
                                <div class="text-xs opacity-90 leading-tight">RASA SAYANGE</div>
                                <div class="text-xs opacity-75">2:45</div>
                            </div>
                        </button>

                        <!-- Show 4 -->
                        <button onclick="directStartShow4()" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="show-button group bg-gradient-to-br from-orange-500 to-red-600 hover:from-orange-600 hover:to-red-700 disabled:from-gray-300 disabled:to-gray-400 text-white rounded-xl p-5 shadow-lg hover:shadow-xl hover:scale-[1.03] active:scale-[0.97] transition-all duration-200 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <div class="flex flex-col items-center justify-center space-y-1">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mb-1 group-hover:bg-white/30 transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-bold">Show 4</div>
                                <div class="text-xs opacity-90 leading-tight">ANGING MAMIRI</div>
                                <div class="text-xs opacity-75">2:58</div>
                            </div>
                        </button>

                        <!-- Show 5 -->
                        <button wire:click="startShow5" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="show-button group bg-gradient-to-br from-teal-500 to-cyan-600 hover:from-teal-600 hover:to-cyan-700 disabled:from-gray-300 disabled:to-gray-400 text-white rounded-xl p-5 shadow-lg hover:shadow-xl hover:scale-[1.03] active:scale-[0.97] transition-all duration-200 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <div class="flex flex-col items-center justify-center space-y-1">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mb-1 group-hover:bg-white/30 transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-bold">Show 5</div>
                                <div class="text-xs opacity-90 leading-tight">CUSTOM 5</div>
                                <div class="text-xs opacity-75">-:--</div>
                            </div>
                        </button>

                        <!-- Show 6 -->
                        <button wire:click="startShow6" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="show-button group bg-gradient-to-br from-yellow-500 to-amber-600 hover:from-yellow-600 hover:to-amber-700 disabled:from-gray-300 disabled:to-gray-400 text-white rounded-xl p-5 shadow-lg hover:shadow-xl hover:scale-[1.03] active:scale-[0.97] transition-all duration-200 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <div class="flex flex-col items-center justify-center space-y-1">
                                <div class="w-10 h-10 bg-white/20 rounded-full flex items-center justify-center mb-1 group-hover:bg-white/30 transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                                    </svg>
                                </div>
                                <div class="text-sm font-bold">Show 6</div>
                                <div class="text-xs opacity-90 leading-tight">CUSTOM 6</div>
                                <div class="text-xs opacity-75">-:--</div>
                            </div>
                        </button>

                        <!-- Volume -->
                        <div class="bg-gradient-to-br from-slate-600 to-slate-700 text-white rounded-xl p-5 shadow-lg">
                            <div class="flex flex-col items-center justify-center h-full space-y-2">
                                <svg class="w-6 h-6 opacity-75" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 4v12a1 1 0 01-1.707.707L4.586 13H2a1 1 0 01-1-1V8a1 1 0 011-1h2.586l3.707-3.707a1 1 0 011.09-.217zM14.657 2.929a1 1 0 011.414 0A9.972 9.972 0 0119 10a9.972 9.972 0 01-2.929 7.071 1 1 0 01-1.414-1.414A7.971 7.971 0 0017 10c0-2.21-.894-4.208-2.343-5.657a1 1 0 010-1.414zm-2.829 2.828a1 1 0 011.415 0A5.983 5.983 0 0115 10a5.984 5.984 0 01-1.757 4.243 1 1 0 01-1.415-1.415A3.984 3.984 0 0013 10a3.983 3.983 0 00-1.172-2.828 1 1 0 010-1.415z" clip-rule="evenodd"/>
                                </svg>
                                <div class="text-xs font-semibold opacity-75">Volume</div>
                                <div class="text-2xl font-black"><?php echo e($volume); ?></div>
                                <div class="flex items-center space-x-2">
                                    <button wire:click="volumeDown" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                            class="bg-white/20 hover:bg-white/30 active:bg-white/40 disabled:bg-white/10 rounded-lg p-2 transition-all disabled:cursor-not-allowed hover:scale-110 active:scale-95">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                    <button wire:click="volumeUp" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                            class="bg-white/20 hover:bg-white/30 active:bg-white/40 disabled:bg-white/10 rounded-lg p-2 transition-all disabled:cursor-not-allowed hover:scale-110 active:scale-95">
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- OFF SEMUA Button (2 Columns - ENHANCED!) -->
                        <button onclick="directStopShow()" <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="group col-span-2 bg-gradient-to-br from-red-600 to-rose-700 hover:from-red-700 hover:to-rose-800 disabled:from-gray-300 disabled:to-gray-400 text-white rounded-xl p-6 shadow-lg hover:shadow-2xl hover:scale-[1.02] active:scale-[0.98] transition-all duration-200 disabled:cursor-not-allowed disabled:hover:scale-100">
                            <div class="flex items-center justify-center space-x-3">
                                <div class="w-12 h-12 bg-white/20 rounded-full flex items-center justify-center group-hover:bg-white/30 transition-colors">
                                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8 7a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1V8a1 1 0 00-1-1H8z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-xl font-black">OFF SEMUA</div>
                                    <div class="text-xs opacity-90">Matikan Pompa & Lagu</div>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <!-- Monitoring Channels & Device Status -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    
                    <!-- Monitoring Channels -->
                    <div class="bg-white rounded-xl p-5 shadow-md">
                        <div class="flex items-center space-x-2 mb-4">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                            </svg>
                            <h3 class="text-base font-bold text-gray-900">Monitoring Channels</h3>
                        </div>

                        <!-- Big Circle Chart -->
                        <div class="flex items-center justify-center mb-4">
                            <div class="relative">
                                <svg class="transform -rotate-90" width="140" height="140">
                                    <circle cx="70" cy="70" r="60" stroke="#e5e7eb" stroke-width="10" fill="none"/>
                                    <circle cx="70" cy="70" r="60" stroke="#3b82f6" stroke-width="10" fill="none"
                                            stroke-dasharray="<?php echo e(2 * 3.14159 * 60); ?>" 
                                            stroke-dashoffset="0"
                                            stroke-linecap="round"/>
                                </svg>
                                <div class="absolute inset-0 flex flex-col items-center justify-center">
                                    <div class="text-4xl font-black text-gray-900">270</div>
                                    <div class="text-xs text-gray-500 font-medium">Channels</div>
                                </div>
                            </div>
                        </div>

                        <!-- Channel Stats -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-2.5 h-2.5 bg-green-500 rounded-full"></div>
                                    <span class="text-xs text-gray-600">Active</span>
                                </div>
                                <span class="text-xs font-bold text-gray-900">270</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-2.5 h-2.5 bg-gray-300 rounded-full"></div>
                                    <span class="text-xs text-gray-600">Inactive</span>
                                </div>
                                <span class="text-xs font-bold text-gray-900">0</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <div class="w-2.5 h-2.5 bg-orange-500 rounded-full"></div>
                                    <span class="text-xs text-gray-600">Error</span>
                                </div>
                                <span class="text-xs font-bold text-gray-900">0</span>
                            </div>
                        </div>
                    </div>

                    <!-- Device Status -->
                    <div class="bg-white rounded-xl p-5 shadow-md">
                        <div class="flex items-center space-x-2 mb-4">
                            <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                            </svg>
                            <h3 class="text-base font-bold text-gray-900">Device Status</h3>
                        </div>

                        <!-- Decoder Grid -->
                        <div class="grid grid-cols-3 gap-2 mb-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 9; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex flex-col items-center justify-center p-3 bg-gray-50 rounded-lg border-2 border-green-500 hover:bg-green-50 transition-colors">
                                    <svg class="w-6 h-6 text-green-500 mb-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <div class="text-xs font-bold text-gray-900">#<?php echo e($i); ?></div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        <!-- More Button -->
                        <button class="w-full py-2 text-xs text-blue-600 hover:text-blue-700 font-medium">
                            View Details
                        </button>
                    </div>

                </div>

            </div>

            <!-- Right Sidebar - System Info (1 column) -->
            <div class="space-y-6">
                
                <!-- Informasi Sistem -->
                <div class="bg-white rounded-xl p-5 shadow-md">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-5 h-5 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <h3 class="text-base font-bold text-gray-900">System Info</h3>
                    </div>

                    <div class="space-y-3">
                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-xs text-gray-600">Shows</span>
                            <span class="text-xs font-semibold text-gray-900">3 Shows</span>
                        </div>

                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-xs text-gray-600">Current Show</span>
                            <span class="text-xs font-bold text-blue-600">
                                <?php echo e($currentShow == 1 ? 'Show 1 (TANAH AIRKU)' : ($currentShow == 2 ? 'Show 2 (BUNGONG JEUMPA)' : ($currentShow == 3 ? 'Show 3 (RASA SAYANGE)' : ($currentShow == 4 ? 'Show 4 (ANGING MAMIRI)' : ($currentShow == 5 ? 'Show 5 (CUSTOM 5)' : ($currentShow == 6 ? 'Show 6 (CUSTOM 6)' : 'Stopped')))))); ?>

                            </span>
                        </div>

                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-xs text-gray-600">Total Duration</span>
                            <span class="text-xs font-semibold text-gray-900"><?php echo e($duration); ?></span>
                        </div>

                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-xs text-gray-600">Decoders</span>
                            <span class="text-xs font-bold text-blue-600"><?php echo e($decoderCount); ?></span>
                        </div>

                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-xs text-gray-600">Channels</span>
                            <span class="text-xs font-bold text-blue-600"><?php echo e($channelCount); ?></span>
                        </div>

                        <div class="flex items-center justify-between py-2 border-b border-gray-100">
                            <span class="text-xs text-gray-600">Patterns</span>
                            <span class="text-xs font-bold text-blue-600"><?php echo e($patternCount); ?> types</span>
                        </div>

                        <div class="flex items-center justify-between py-2">
                            <span class="text-xs text-gray-600">Volume</span>
                            <span class="text-xs font-semibold text-gray-900"><?php echo e($volume); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-xl p-5 shadow-md">
                    <div class="flex items-center space-x-2 mb-4">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <h3 class="text-base font-bold text-gray-900">Recent Activity</h3>
                    </div>

                    <div class="space-y-2">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected): ?>
                        <div class="flex items-start space-x-2">
                            <div class="w-1.5 h-1.5 bg-green-500 rounded-full mt-1.5 animate-pulse"></div>
                            <div class="flex-1">
                                <div class="text-xs text-gray-900">ESP32 Connected</div>
                                <div class="text-xs text-gray-500"><?php echo e(now()->format('H:i')); ?></div>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPlaying): ?>
                        <div class="flex items-start space-x-2">
                            <div class="w-1.5 h-1.5 bg-green-500 rounded-full mt-1.5 animate-pulse"></div>
                            <div class="flex-1">
                                <div class="text-xs text-gray-900">Show Started</div>
                                <div class="text-xs text-gray-500"><?php echo e(now()->format('H:i')); ?></div>
                            </div>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <div class="flex items-start space-x-2">
                            <div class="w-1.5 h-1.5 bg-green-500 rounded-full mt-1.5"></div>
                            <div class="flex-1">
                                <div class="text-xs text-gray-900">System Ready</div>
                                <div class="text-xs text-gray-500"><?php echo e(now()->subMinutes(2)->format('H:i')); ?></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

    </div>

    <!-- Auto refresh -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPlaying): ?>
        <div wire:poll.2s="getStatus"></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <!-- Sequence progress polling -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSequencePlaying): ?>
        <div wire:poll.1s="checkSequenceProgress"></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <!-- Auto retry connection every 5 seconds if disconnected -->
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$isConnected): ?>
        <div wire:poll.5s="checkConnection"></div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    
    <!-- Hidden Audio Players for Show Sync -->
    <audio id="show1Audio" preload="auto">
        <source src="<?php echo e(asset($audioFile)); ?>" type="audio/mp4">
    </audio>
    
    <audio id="show2Audio" preload="auto">
        <source src="<?php echo e(asset($audio2File)); ?>" type="audio/mpeg">
    </audio>
    
    <audio id="show3Audio" preload="auto">
        <source src="<?php echo e(asset($audio3File)); ?>" type="audio/mpeg">
    </audio>
    
    <audio id="show4Audio" preload="auto">
        <source src="<?php echo e(asset($audio4File)); ?>" type="audio/mpeg">
    </audio>

</div>

<script>
    // ESP32 IP Address
    const ESP32_IP = '192.168.43.51';
    
    // Direct ESP32 Control Functions (bypass Laravel/Livewire)
    function directStartShow1() {
        fetch(`http://${ESP32_IP}/start1`, { mode: 'no-cors' })
            .then(() => {
                // Trigger audio
                window.dispatchEvent(new Event('show1-started'));
                console.log('✅ Show 1 started directly');
            })
            .catch(err => console.error('Show 1 failed:', err));
    }
    
    function directStartShow2() {
        fetch(`http://${ESP32_IP}/start2`, { mode: 'no-cors' })
            .then(() => {
                window.dispatchEvent(new Event('show2-started'));
                console.log('✅ Show 2 started directly');
            })
            .catch(err => console.error('Show 2 failed:', err));
    }
    
    function directStartShow3() {
        fetch(`http://${ESP32_IP}/start3`, { mode: 'no-cors' })
            .then(() => {
                window.dispatchEvent(new Event('show3-started'));
                console.log('✅ Show 3 started directly');
            })
            .catch(err => console.error('Show 3 failed:', err));
    }
    
    function directStartShow4() {
        fetch(`http://${ESP32_IP}/start4`, { mode: 'no-cors' })
            .then(() => {
                window.dispatchEvent(new Event('show4-started'));
                console.log('✅ Show 4 started directly');
            })
            .catch(err => console.error('Show 4 failed:', err));
    }
    
    function directStopShow() {
        fetch(`http://${ESP32_IP}/stop`, { mode: 'no-cors' })
            .then(() => {
                window.dispatchEvent(new Event('show-stopped'));
                console.log('⏹️ Show stopped directly');
            })
            .catch(err => console.error('Stop failed:', err));
    }
    
    // Update clock every second
    setInterval(() => {
        const now = new Date();
        document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-US', { hour12: false });
    }, 1000);
    
    // Audio Players
    const show1Audio = document.getElementById('show1Audio');
    const show2Audio = document.getElementById('show2Audio');
    const show3Audio = document.getElementById('show3Audio');
    const show4Audio = document.getElementById('show4Audio');
    
    // Unlock audio on first user interaction
    document.addEventListener('click', function unlockAudio() {
        show1Audio.play().then(() => show1Audio.pause()).catch(() => {});
        show2Audio.play().then(() => show2Audio.pause()).catch(() => {});
        show3Audio.play().then(() => show3Audio.pause()).catch(() => {});
        show4Audio.play().then(() => show4Audio.pause()).catch(() => {});
        document.removeEventListener('click', unlockAudio);
    }, { once: true });
    
    // Listen for Show 1 start
    window.addEventListener('show1-started', event => {
        show1Audio.currentTime = 0;
        show1Audio.play().catch(err => {
            // Silent error handling
        });
        
        // Auto-stop after 3:11 (191 seconds)
        setTimeout(() => {
            show1Audio.pause();
            show1Audio.currentTime = 0;
        }, 191000);
    });
    
    // Listen for Show 2 start
    window.addEventListener('show2-started', event => {
        show2Audio.currentTime = 0;
        show2Audio.play().catch(err => {
            // Silent error handling
        });
        
        // Auto-stop after 3:09 (189 seconds)
        setTimeout(() => {
            show2Audio.pause();
            show2Audio.currentTime = 0;
        }, 189000);
    });
    
    // Listen for Show 3 start  
    window.addEventListener('show3-started', event => {
        show3Audio.currentTime = 0;
        show3Audio.play().catch(err => {
            // Silent error handling
        });
        
        // Auto-stop after 2:45 (165 seconds)
        setTimeout(() => {
            show3Audio.pause();
            show3Audio.currentTime = 0;
        }, 165000);
    });
    
    // Listen for Show 4 start  
    window.addEventListener('show4-started', event => {
        show4Audio.currentTime = 0;
        show4Audio.play().catch(err => {
            // Silent error handling
        });
        
        // Auto-stop after 2:58 (178 seconds)
        setTimeout(() => {
            show4Audio.pause();
            show4Audio.currentTime = 0;
        }, 178000);
    });
    
    // Listen for stop event
    window.addEventListener('show-stopped', event => {
        show1Audio.pause();
        show1Audio.currentTime = 0;
        show2Audio.pause();
        show2Audio.currentTime = 0;
        show3Audio.pause();
        show3Audio.currentTime = 0;
        show4Audio.pause();
        show4Audio.currentTime = 0;
    });
</script><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\monas-control-v2.blade.php ENDPATH**/ ?>