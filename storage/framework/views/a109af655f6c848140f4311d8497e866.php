<div class="min-h-screen bg-gradient-to-br from-slate-950 via-indigo-950 to-purple-950 relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 opacity-30">
        <div class="absolute top-0 -left-4 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-0 -right-4 w-96 h-96 bg-cyan-500 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-8 left-20 w-96 h-96 bg-pink-500 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>
    
    <!-- Content Wrapper -->
    <div class="relative z-10">
    <!-- Header -->
    <div class="bg-black/40 backdrop-blur-xl border-b border-white/10 sticky top-0 z-50 shadow-2xl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <div class="text-6xl animate-bounce-slow">🏛️</div>
                        <div class="absolute inset-0 bg-yellow-400/20 blur-2xl rounded-full"></div>
                    </div>
                    <div>
                        <h1 class="text-4xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 via-purple-400 to-pink-400 animate-gradient">
                            MONAS CONTROL
                        </h1>
                        <p class="text-sm text-cyan-300 font-semibold tracking-wider">9 Decoder System • 270 Channels • Epic Show</p>
                    </div>
                </div>
                
                <!-- Connection Status -->
                <div class="flex items-center space-x-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected): ?>
                        <div class="relative flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-green-500/30 to-emerald-500/30 border-2 border-green-400/50 rounded-2xl shadow-lg shadow-green-500/20">
                            <div class="relative">
                                <div class="w-3 h-3 bg-green-400 rounded-full animate-ping absolute"></div>
                                <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                            </div>
                            <span class="text-green-300 text-sm font-bold uppercase tracking-wide">Online</span>
                        </div>
                    <?php else: ?>
                        <div class="flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-red-500/30 to-rose-500/30 border-2 border-red-400/50 rounded-2xl">
                            <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                            <span class="text-red-300 text-sm font-bold uppercase tracking-wide">Offline</span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    
                    <button wire:click="refreshStatus" 
                            class="group p-3 bg-gradient-to-br from-indigo-500/20 to-purple-500/20 hover:from-indigo-500/40 hover:to-purple-500/40 border-2 border-indigo-400/30 hover:border-indigo-400/60 rounded-2xl transition-all duration-300 transform hover:scale-110 hover:rotate-180">
                        <svg class="w-6 h-6 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        <!-- Flash Messages -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
            <div class="mb-6 p-4 bg-green-500/20 border border-green-500/50 rounded-lg flex items-center space-x-3 animate-fade-in">
                <svg class="w-5 h-5 text-green-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                </svg>
                <span class="text-green-400 font-medium"><?php echo e(session('success')); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('error')): ?>
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/50 rounded-lg flex items-center space-x-3 animate-fade-in">
                <svg class="w-5 h-5 text-red-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                <span class="text-red-400 font-medium"><?php echo e(session('error')); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('warning')): ?>
            <div class="mb-6 p-4 bg-yellow-500/20 border border-yellow-500/50 rounded-lg flex items-center space-x-3 animate-fade-in">
                <svg class="w-5 h-5 text-yellow-400 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span class="text-yellow-400 font-medium"><?php echo e(session('warning')); ?></span>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            
            <!-- Main Control Panel - Left Side (2 columns) -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Status Display -->
                <div class="bg-gradient-to-br from-slate-800/60 to-slate-900/60 backdrop-blur-2xl border-2 border-cyan-500/30 rounded-3xl p-8 shadow-2xl shadow-cyan-500/10 transform hover:scale-[1.02] transition-all duration-300">
                    <div class="text-center">
                        <div class="text-sm text-cyan-400 mb-3 uppercase tracking-widest font-bold">Show Status</div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPlaying): ?>
                            <div class="relative inline-block mb-6">
                                <div class="absolute inset-0 bg-green-400 blur-3xl opacity-50 animate-pulse"></div>
                                <div class="relative flex items-center justify-center space-x-4 px-8 py-4 bg-gradient-to-r from-green-500 to-emerald-500 rounded-2xl shadow-xl">
                                    <div class="w-4 h-4 bg-white rounded-full animate-pulse"></div>
                                    <span class="text-5xl font-black text-white tracking-wider">PLAYING</span>
                                    <div class="w-4 h-4 bg-white rounded-full animate-pulse"></div>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="relative inline-block mb-6">
                                <div class="relative flex items-center justify-center space-x-4 px-8 py-4 bg-gradient-to-r from-slate-700 to-slate-800 rounded-2xl border-2 border-slate-600">
                                    <div class="w-4 h-4 bg-slate-500 rounded-full"></div>
                                    <span class="text-5xl font-black text-slate-400 tracking-wider">STOPPED</span>
                                </div>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                        <!-- Progress Bar -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPlaying): ?>
                            <div class="mb-6">
                                <div class="relative w-full bg-slate-800/80 rounded-2xl h-6 overflow-hidden border-2 border-cyan-500/30 shadow-inner">
                                    <div class="absolute inset-0 bg-gradient-to-r from-cyan-500/20 via-purple-500/20 to-pink-500/20 animate-pulse"></div>
                                    <div class="relative h-full bg-gradient-to-r from-cyan-500 via-purple-500 to-pink-500 transition-all duration-500 rounded-xl shadow-lg shadow-cyan-500/50"
                                         style="width: <?php echo e($progress); ?>%">
                                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/30 to-transparent animate-shimmer"></div>
                                    </div>
                                </div>
                                <div class="mt-3 flex justify-between items-center text-sm font-mono">
                                    <span class="text-cyan-300 font-bold"><?php echo e($timeElapsed); ?></span>
                                    <span class="text-2xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400"><?php echo e($progress); ?>%</span>
                                    <span class="text-pink-300 font-bold"><?php echo e($duration); ?></span>
                                </div>
                            </div>

                            <!-- Step Counter -->
                            <div class="flex items-center justify-center space-x-3 p-4 bg-gradient-to-r from-indigo-500/20 to-purple-500/20 rounded-2xl border border-indigo-400/30">
                                <span class="text-indigo-300 text-lg">Step:</span>
                                <span class="text-3xl font-black text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-purple-400"><?php echo e(number_format($currentStep)); ?></span>
                                <span class="text-indigo-300 text-lg">/</span>
                                <span class="text-xl font-bold text-indigo-400"><?php echo e(number_format($totalSteps)); ?></span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Main Controls -->
                <div class="grid grid-cols-2 gap-6">
                    <!-- Start Button -->
                    <button wire:click="startShow"
                            <?php if(!$isConnected): ?> disabled <?php endif; ?>
                            class="group relative overflow-hidden bg-gradient-to-br from-green-500 via-emerald-500 to-teal-500 hover:from-green-600 hover:via-emerald-600 hover:to-teal-600 disabled:from-gray-700 disabled:to-gray-800 disabled:cursor-not-allowed text-white font-black py-10 px-8 rounded-3xl shadow-2xl transition-all duration-500 transform hover:scale-105 hover:-translate-y-2 hover:shadow-green-500/50 disabled:transform-none border-4 border-green-400/30 hover:border-green-300/60">
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                        <div class="absolute inset-0 bg-green-400/0 group-hover:bg-green-400/20 blur-2xl transition-all duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center space-y-3">
                            <svg class="w-16 h-16 drop-shadow-2xl" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M6.3 2.841A1.5 1.5 0 004 4.11V15.89a1.5 1.5 0 002.3 1.269l9.344-5.89a1.5 1.5 0 000-2.538L6.3 2.84z"/>
                            </svg>
                            <span class="text-4xl tracking-wider drop-shadow-lg">START</span>
                            <span class="text-xs opacity-80 uppercase tracking-widest">Begin Show</span>
                        </div>
                    </button>

                    <!-- Stop Button -->
                    <button wire:click="stopShow"
                            <?php if(!$isConnected): ?> disabled <?php endif; ?>
                            class="group relative overflow-hidden bg-gradient-to-br from-red-500 via-rose-500 to-pink-500 hover:from-red-600 hover:via-rose-600 hover:to-pink-600 disabled:from-gray-700 disabled:to-gray-800 disabled:cursor-not-allowed text-white font-black py-10 px-8 rounded-3xl shadow-2xl transition-all duration-500 transform hover:scale-105 hover:-translate-y-2 hover:shadow-red-500/50 disabled:transform-none border-4 border-red-400/30 hover:border-red-300/60">
                        <div class="absolute inset-0 bg-gradient-to-r from-transparent via-white/20 to-transparent transform -skew-x-12 -translate-x-full group-hover:translate-x-full transition-transform duration-1000"></div>
                        <div class="absolute inset-0 bg-red-400/0 group-hover:bg-red-400/20 blur-2xl transition-all duration-500"></div>
                        <div class="relative flex flex-col items-center justify-center space-y-3">
                            <svg class="w-16 h-16 drop-shadow-2xl" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8 7a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1V8a1 1 0 00-1-1H8z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-4xl tracking-wider drop-shadow-lg">STOP</span>
                            <span class="text-xs opacity-80 uppercase tracking-widest">End Show</span>
                        </div>
                    </button>
                </div>

                <!-- Volume Controls -->
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6">
                    <div class="flex items-center justify-between mb-4">
                        <div class="flex items-center space-x-3">
                            <svg class="w-6 h-6 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 4v12a1 1 0 01-1.707.707L4.586 13H2a1 1 0 01-1-1V8a1 1 0 011-1h2.586l3.707-3.707a1 1 0 011.09-.217zM14.657 2.929a1 1 0 011.414 0A9.972 9.972 0 0119 10a9.972 9.972 0 01-2.929 7.071 1 1 0 01-1.414-1.414A7.971 7.971 0 0017 10c0-2.21-.894-4.208-2.343-5.657a1 1 0 010-1.414zm-2.829 2.828a1 1 0 011.415 0A5.983 5.983 0 0115 10a5.984 5.984 0 01-1.757 4.243 1 1 0 01-1.415-1.415A3.984 3.984 0 0013 10a3.983 3.983 0 00-1.172-2.828 1 1 0 010-1.415z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-white font-semibold text-lg">Volume Control</span>
                        </div>
                        <div class="text-3xl font-bold text-amber-400 font-mono"><?php echo e($volume); ?></div>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <button wire:click="volumeDown"
                                <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="bg-gradient-to-br from-amber-500/20 to-amber-600/20 hover:from-amber-500/30 hover:to-amber-600/30 disabled:from-gray-600/20 disabled:to-gray-700/20 disabled:cursor-not-allowed border border-amber-500/50 hover:border-amber-400/70 text-amber-300 font-bold py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 disabled:transform-none flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 4v12a1 1 0 01-1.707.707L4.586 13H2a1 1 0 01-1-1V8a1 1 0 011-1h2.586l3.707-3.707a1 1 0 011.09-.217zM12.293 7.293a1 1 0 011.414 0L15 8.586l1.293-1.293a1 1 0 111.414 1.414L16.414 10l1.293 1.293a1 1 0 01-1.414 1.414L15 11.414l-1.293 1.293a1 1 0 01-1.414-1.414L13.586 10l-1.293-1.293a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-lg">DECREASE</span>
                        </button>

                        <button wire:click="volumeUp"
                                <?php if(!$isConnected): ?> disabled <?php endif; ?>
                                class="bg-gradient-to-br from-amber-500/20 to-amber-600/20 hover:from-amber-500/30 hover:to-amber-600/30 disabled:from-gray-600/20 disabled:to-gray-700/20 disabled:cursor-not-allowed border border-amber-500/50 hover:border-amber-400/70 text-amber-300 font-bold py-4 px-6 rounded-xl transition-all duration-200 transform hover:scale-105 disabled:transform-none flex items-center justify-center space-x-2">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M9.383 3.076A1 1 0 0110 4v12a1 1 0 01-1.707.707L4.586 13H2a1 1 0 01-1-1V8a1 1 0 011-1h2.586l3.707-3.707a1 1 0 011.09-.217zM14.657 2.929a1 1 0 011.414 0A9.972 9.972 0 0119 10a9.972 9.972 0 01-2.929 7.071 1 1 0 01-1.414-1.414A7.971 7.971 0 0017 10c0-2.21-.894-4.208-2.343-5.657a1 1 0 010-1.414zm-2.829 2.828a1 1 0 011.415 0A5.983 5.983 0 0115 10a5.984 5.984 0 01-1.757 4.243 1 1 0 01-1.415-1.415A3.984 3.984 0 0013 10a3.983 3.983 0 00-1.172-2.828 1 1 0 010-1.415z" clip-rule="evenodd"/>
                            </svg>
                            <span class="text-lg">INCREASE</span>
                        </button>
                    </div>

                    <!-- Volume Bar -->
                    <div class="mt-4 w-full bg-white/10 rounded-full h-2 overflow-hidden">
                        <div class="h-full bg-gradient-to-r from-amber-500 to-amber-400 transition-all duration-300 rounded-full"
                             style="width: <?php echo e(($volume / 30) * 100); ?>%"></div>
                    </div>
                </div>

            </div>

            <!-- Info Panel - Right Side (1 column) -->
            <div class="space-y-6">
                
                <!-- System Info -->
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6 shadow-xl">
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center space-x-2">
                        <svg class="w-6 h-6 text-cyan-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                        </svg>
                        <span>System Info</span>
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-gray-400">Show</span>
                            <span class="text-white font-semibold">Monas Show 1</span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-gray-400">Duration</span>
                            <span class="text-white font-semibold font-mono"><?php echo e($duration); ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-gray-400">Decoders</span>
                            <span class="text-cyan-400 font-bold"><?php echo e($decoderCount); ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-gray-400">Channels</span>
                            <span class="text-cyan-400 font-bold"><?php echo e($channelCount); ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-gray-400">Patterns</span>
                            <span class="text-purple-400 font-bold"><?php echo e($patternCount); ?> types</span>
                        </div>
                        <div class="flex justify-between items-center py-2">
                            <span class="text-gray-400">Total Steps</span>
                            <span class="text-white font-semibold font-mono"><?php echo e(number_format($totalSteps)); ?></span>
                        </div>
                    </div>
                </div>

                <!-- ESP32 Connection -->
                <div class="bg-white/5 backdrop-blur-md border border-white/10 rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-4 flex items-center space-x-2">
                        <svg class="w-6 h-6 text-blue-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                        </svg>
                        <span>ESP32 Device</span>
                    </h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-gray-400">IP Address</span>
                            <span class="text-white font-mono text-sm"><?php echo e($esp32Ip); ?></span>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-white/10">
                            <span class="text-gray-400">Status</span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected): ?>
                                <span class="px-3 py-1 bg-green-500/20 text-green-400 text-xs font-semibold rounded-full">Online</span>
                            <?php else: ?>
                                <span class="px-3 py-1 bg-red-500/20 text-red-400 text-xs font-semibold rounded-full">Offline</span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lastUpdate): ?>
                            <div class="flex justify-between items-center py-2">
                                <span class="text-gray-400">Last Update</span>
                                <span class="text-gray-300 text-xs"><?php echo e($lastUpdate->diffForHumans()); ?></span>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>

                <!-- Pattern Info -->
                <div class="bg-gradient-to-br from-purple-500/10 to-pink-500/10 backdrop-blur-md border border-purple-500/30 rounded-2xl p-6">
                    <h3 class="text-xl font-bold text-white mb-3 flex items-center space-x-2">
                        <svg class="w-6 h-6 text-purple-400" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                        </svg>
                        <span>Choreography</span>
                    </h3>
                    <p class="text-gray-300 text-sm leading-relaxed">
                        <?php echo e($patternCount); ?> unique pattern types including wave, burst, spiral, cross, expansion, groups, double wave, circle, explosion, snake, and sparkle. All 270 channels operating independently!
                    </p>
                </div>

            </div>

        </div>

        <!-- Footer Info -->
        <div class="mt-8 text-center pb-8">
            <p class="text-cyan-300 text-sm font-semibold tracking-wide">
                Monas Event 2026 | ESP32-S3 Control System
            </p>
            <p class="text-indigo-400 text-xs mt-2 font-medium">
                Professional Water Fountain Show Controller
            </p>
        </div>

    </div>
    <!-- End Content Wrapper -->

</div>
<!-- End Main Container -->

<style>
    @keyframes fade-in {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-fade-in {
        animation: fade-in 0.3s ease-out;
    }
    
    @keyframes blob {
        0%, 100% { transform: translate(0, 0) scale(1); }
        25% { transform: translate(20px, -50px) scale(1.1); }
        50% { transform: translate(-20px, 20px) scale(0.9); }
        75% { transform: translate(50px, 50px) scale(1.05); }
    }
    
    .animate-blob {
        animation: blob 7s infinite;
    }
    
    .animation-delay-2000 {
        animation-delay: 2s;
    }
    
    .animation-delay-4000 {
        animation-delay: 4s;
    }
    
    @keyframes gradient {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    .animate-gradient {
        background-size: 200% 200%;
        animation: gradient 3s ease infinite;
    }
    
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    .animate-shimmer {
        animation: shimmer 2s infinite;
    }
    
    @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .animate-bounce-slow {
        animation: bounce-slow 3s ease-in-out infinite;
    }
</style><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\monas-control.blade.php ENDPATH**/ ?>