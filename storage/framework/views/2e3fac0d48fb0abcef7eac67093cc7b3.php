<div class="min-h-screen bg-gray-50" x-data>
    <!-- Top Navigation Bar -->
    <div class="bg-white border-b border-gray-200 px-6 py-3">
        <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
                <!-- Logo/Brand -->
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-md">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">Fountain Control</h1>
                        <p class="text-xs text-gray-500">Dashboard v2.0</p>
                    </div>
                </div>
                
                <!-- Quick Stats Badges -->
                <div class="flex items-center space-x-2 ml-8">
                    <!-- System Health -->
                    <div class="flex items-center space-x-2 bg-gradient-to-r <?php echo e($isConnected ? 'from-green-50 to-emerald-50 border-green-200' : 'from-red-50 to-pink-50 border-red-200'); ?> border px-3 py-1.5 rounded-lg">
                        <div class="w-2 h-2 <?php echo e($isConnected ? 'bg-green-500' : 'bg-red-500'); ?> rounded-full <?php echo e($isConnected ? 'animate-pulse' : ''); ?>"></div>
                        <span class="text-xs font-semibold <?php echo e($isConnected ? 'text-green-700' : 'text-red-700'); ?>"><?php echo e($isConnected ? 'System Online' : 'System Offline'); ?></span>
                    </div>
                    
                    <!-- Active Pumps Badge -->
                    <div class="flex items-center space-x-2 bg-gradient-to-r from-blue-50 to-indigo-50 border border-blue-200 px-3 py-1.5 rounded-lg">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span class="text-xs font-semibold text-blue-700"><?php echo e($pumpStates->where('is_on', true)->count()); ?>/3 Active</span>
                    </div>
                    
                    <!-- Power Usage Badge -->
                    <div class="flex items-center space-x-2 bg-gradient-to-r from-yellow-50 to-amber-50 border border-yellow-200 px-3 py-1.5 rounded-lg">
                        <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                        <span class="text-xs font-semibold text-yellow-700"><?php echo e(number_format($powerLogs->first()->power_watts ?? 0)); ?>W</span>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <!-- Logo Partners - 2 Logo -->
                <div class="flex items-center space-x-4 pr-4 border-r border-gray-200">
                    <img src="<?php echo e(asset('image/image.png')); ?>" alt="Logo 1" class="h-10 w-auto object-contain">
                    <img src="<?php echo e(asset('image/image copy.png')); ?>" alt="Logo 2" class="h-10 w-auto object-contain">
                </div>
                
                <!-- Notification Bell -->
                <div class="relative" x-data="{ open: false }">
                    <button @click="open = !open" class="relative p-2 text-gray-600 hover:bg-gray-100 rounded-lg transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                        </svg>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected || $pumpStates->where('is_on', true)->count() > 0): ?>
                        <span class="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full animate-pulse"></span>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </button>
                    
                    <!-- Notification Dropdown - UI LEBIH CANTIK -->
                    <div x-show="open" @click.away="open = false" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95" class="absolute right-0 mt-3 w-96 bg-white rounded-2xl shadow-2xl border border-gray-200 z-50 overflow-hidden">
                        <!-- Header -->
                        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 p-4">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center space-x-2">
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                    <h3 class="font-bold text-white text-lg">Notifications</h3>
                                </div>
                                <span class="text-xs bg-white text-blue-600 px-2.5 py-1 rounded-full font-bold"><?php echo e(($isConnected ? 1 : 0) + $pumpStates->where('is_on', true)->count()); ?></span>
                            </div>
                        </div>
                        
                        <!-- Notification List -->
                        <div class="max-h-96 overflow-y-auto bg-gray-50">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected || $pumpStates->where('is_on', true)->count() > 0): ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected): ?>
                                <div class="p-4 bg-white hover:bg-green-50 border-b border-gray-100 cursor-pointer transition group">
                                    <div class="flex items-start space-x-3">
                                        <div class="w-12 h-12 bg-gradient-to-br from-green-400 to-emerald-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between mb-1">
                                                <p class="text-sm font-bold text-gray-900">ESP32 Connected</p>
                                                <span class="text-xs text-green-600 font-semibold">● Online</span>
                                            </div>
                                            <p class="text-xs text-gray-600 leading-relaxed">System is online and all components are operational</p>
                                            <div class="flex items-center space-x-1 mt-2">
                                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span class="text-xs text-gray-400">Just now</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pumpStates->where('is_on', true); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pump): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="p-4 bg-white hover:bg-blue-50 border-b border-gray-100 cursor-pointer transition group">
                                    <div class="flex items-start space-x-3">
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-400 to-indigo-500 rounded-xl flex items-center justify-center flex-shrink-0 shadow-md">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                            </svg>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <div class="flex items-center justify-between mb-1">
                                                <p class="text-sm font-bold text-gray-900">Pump <?php echo e($pump->pump_number); ?> Running</p>
                                                <span class="text-xs text-blue-600 font-semibold"><?php echo e($pump->speed); ?>%</span>
                                            </div>
                                            <p class="text-xs text-gray-600 leading-relaxed">Water pump is active and operating at <?php echo e($pump->speed); ?>% speed</p>
                                            <div class="flex items-center space-x-1 mt-2">
                                                <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                                <span class="text-xs text-gray-400">Active now</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <?php else: ?>
                            <!-- Empty State -->
                            <div class="p-10 text-center bg-white">
                                <div class="w-20 h-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                    <svg class="w-10 h-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"></path>
                                    </svg>
                                </div>
                                <h4 class="text-sm font-bold text-gray-900 mb-2">All Clear!</h4>
                                <p class="text-xs text-gray-500 leading-relaxed">No notifications at the moment.<br>You'll be notified when something happens.</p>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        
                        <!-- Footer -->
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isConnected || $pumpStates->where('is_on', true)->count() > 0): ?>
                        <div class="bg-gray-50 px-4 py-3 border-t border-gray-200">
                            <button @click="open = false" class="w-full text-center text-sm font-semibold text-blue-600 hover:text-blue-700 transition">
                                Close
                            </button>
                        </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>
                </div>
                <div class="flex items-center space-x-2 bg-blue-50 px-3 py-2 rounded-lg cursor-pointer hover:bg-blue-100 transition">
                    <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <span class="text-sm font-semibold text-gray-700">Admin</span>
                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <div class="p-6 space-y-6 max-w-full">
        <!-- Hero Header with Fountain Image -->
        <div class="relative rounded-2xl overflow-hidden shadow-sm h-48">
            <img src="https://images.unsplash.com/photo-1547036967-23d11aacaee0?w=1200&h=300&fit=crop" alt="Fountain" class="w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-900/60 via-blue-800/40 to-transparent"></div>
            <div class="absolute inset-0 p-8 flex items-center justify-between">
                <div>
                    <div class="text-xs text-blue-200 font-semibold mb-2 uppercase tracking-wider">FOUNTAIN CONTROL DASHBOARD</div>
                    <h1 class="text-4xl font-bold text-white mb-2">Real-time System Monitoring</h1>
                    <p class="text-sm text-blue-100">Pantau dan kelola sistem air mancur secara real-time dengan mudah dan efisien.</p>
                </div>
                <div class="bg-white/95 backdrop-blur-sm rounded-2xl px-6 py-4 shadow-lg border border-blue-100">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-3xl font-bold text-gray-900" id="live-clock"><?php echo e(now()->format('H:i:s')); ?></div>
                            <div class="text-xs text-gray-500"><?php echo e(now()->format('d M Y')); ?></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Cards - 4 KOLOM HORIZONTAL DENGAN WARNA -->
        <div class="flex gap-4 flex-nowrap overflow-x-auto pb-2">
            <!-- ESP32 - MERAH -->
            <div class="relative <?php echo e($isConnected ? 'bg-gradient-to-br from-blue-50 to-blue-100' : 'bg-gradient-to-br from-red-50 to-pink-50'); ?> rounded-2xl p-4 shadow-sm hover:shadow-md transition cursor-pointer border <?php echo e($isConnected ? 'border-blue-100' : 'border-red-100'); ?> flex-shrink-0 overflow-hidden" style="width: calc(25% - 12px);">
                <div class="absolute top-0 right-0 w-24 h-24 <?php echo e($isConnected ? 'bg-blue-200' : 'bg-red-100'); ?> rounded-full opacity-20 -mr-8 -mt-8"></div>
                <div class="relative z-10">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 <?php echo e($isConnected ? 'bg-blue-500' : 'bg-red-400'); ?> rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-semibold text-gray-500 uppercase">ESP32</div>
                            <div class="text-base font-bold text-gray-900 truncate"><?php echo e($isConnected ? 'Connected' : 'Disconnected'); ?></div>
                            <div class="text-xs <?php echo e($isConnected ? 'text-green-600' : 'text-red-600'); ?> font-medium"><?php echo e($isConnected ? 'Online' : 'Offline'); ?></div>
                        </div>
                    </div>
                </div>
                <svg class="w-4 h-4 text-gray-300 absolute top-4 right-4 z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>

            <!-- LED STATUS - BIRU -->
            <div class="relative bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition cursor-pointer border border-blue-100 flex-shrink-0 overflow-hidden" style="width: calc(25% - 12px);">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-blue-200 to-indigo-200 rounded-full opacity-20 -mr-12 -mt-12"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-blue-100 rounded-full opacity-15 -ml-8 -mb-8"></div>
                <div class="relative z-10">
                    <div class="flex items-start space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-semibold text-blue-600 uppercase mb-1">LED STATUS</div>
                            <!-- Color Name with Preview -->
                            <div class="flex items-center space-x-2 mb-1">
                                <div class="w-5 h-5 rounded-md border-2 border-white shadow-sm flex-shrink-0" style="background-color: rgb(<?php echo e($ledState->red); ?>, <?php echo e($ledState->green); ?>, <?php echo e($ledState->blue); ?>);"></div>
                                <div class="text-sm font-bold text-gray-900 truncate">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ledState->red == 0 && $ledState->green == 0 && $ledState->blue == 0): ?>
                                        Off
                                    <?php elseif($ledState->red > 200 && $ledState->green < 50 && $ledState->blue < 50): ?>
                                        Red
                                    <?php elseif($ledState->green > 200 && $ledState->red < 50 && $ledState->blue < 50): ?>
                                        Green
                                    <?php elseif($ledState->blue > 200 && $ledState->red < 50 && $ledState->green < 50): ?>
                                        Blue
                                    <?php elseif($ledState->red > 200 && $ledState->green > 200 && $ledState->blue < 50): ?>
                                        Yellow
                                    <?php elseif($ledState->red > 200 && $ledState->blue > 200 && $ledState->green < 50): ?>
                                        Purple
                                    <?php elseif($ledState->green > 200 && $ledState->blue > 200 && $ledState->red < 50): ?>
                                        Cyan
                                    <?php elseif($ledState->red > 200 && $ledState->green > 200 && $ledState->blue > 200): ?>
                                        White
                                    <?php else: ?>
                                        Mixed
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                            <!-- RGB Values -->
                            <div class="text-[10px] text-gray-500 mb-1"><?php echo e($ledState->red); ?>,<?php echo e($ledState->green); ?>,<?php echo e($ledState->blue); ?></div>
                            <!-- Status -->
                            <div class="text-xs <?php echo e($ledState->is_on ? 'text-blue-600' : 'text-gray-500'); ?> font-medium"><?php echo e($ledState->is_on ? 'Active' : 'Inactive'); ?></div>
                        </div>
                    </div>
                </div>
                <svg class="w-4 h-4 text-blue-300 absolute top-4 right-4 z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>

            <!-- BRIGHTNESS - HIJAU/TEAL DENGAN WARNA -->
            <div class="relative bg-gradient-to-br from-teal-50 via-emerald-50 to-green-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition cursor-pointer border border-teal-200 flex-shrink-0 overflow-hidden" style="width: calc(25% - 12px);">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-teal-300 to-emerald-300 rounded-full opacity-20 -mr-12 -mt-12"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-green-200 rounded-full opacity-15 -ml-8 -mb-8"></div>
                <div class="relative z-10">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-teal-500 to-emerald-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-semibold text-teal-600 uppercase">BRIGHTNESS</div>
                            <div class="text-3xl font-bold text-gray-900"><?php echo e($ledState->brightness); ?><span class="text-base text-teal-600">%</span></div>
                        </div>
                    </div>
                </div>
                <svg class="w-4 h-4 text-teal-300 absolute top-4 right-4 z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>

            <!-- ACTIVE PUMPS - UNGU DENGAN WARNA -->
            <div class="relative bg-gradient-to-br from-purple-50 via-purple-100 to-violet-100 rounded-2xl p-4 shadow-sm hover:shadow-md transition cursor-pointer border border-purple-200 flex-shrink-0 overflow-hidden" style="width: calc(25% - 12px);">
                <div class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-purple-300 to-violet-300 rounded-full opacity-20 -mr-12 -mt-12"></div>
                <div class="absolute bottom-0 left-0 w-20 h-20 bg-purple-200 rounded-full opacity-15 -ml-8 -mb-8"></div>
                <div class="relative z-10">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-violet-600 rounded-2xl flex items-center justify-center flex-shrink-0 shadow-md">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-semibold text-purple-600 uppercase">ACTIVE PUMPS</div>
                            <div class="text-3xl font-bold text-gray-900"><?php echo e($pumpStates->where('is_on', true)->count()); ?><span class="text-base text-purple-600">/3</span></div>
                            <div class="text-xs text-purple-600 font-medium"><?php echo e($pumpStates->where('is_on', true)->count()); ?> Running</div>
                        </div>
                    </div>
                </div>
                <svg class="w-4 h-4 text-purple-300 absolute top-4 right-4 z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
        </div>

        <!-- Pump Cards - 3 PUMP CARDS HORIZONTAL SAMA PANJANG -->
        <div class="grid grid-cols-3 gap-4 pb-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pumpStates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pump): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="relative bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition cursor-pointer border border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-blue-500 rounded-2xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path>
                            </svg>
                        </div>
                        <div>
                            <div class="text-base font-bold text-gray-900">Pump <?php echo e($pump->pump_number); ?></div>
                            <div class="text-xs <?php echo e($pump->is_on ? 'text-blue-600' : 'text-gray-500'); ?> font-medium"><?php echo e($pump->is_on ? 'Running' : 'Idle'); ?></div>
                        </div>
                    </div>
                    <div class="text-3xl font-bold text-gray-900"><?php echo e($pump->speed); ?><span class="text-base text-gray-500">%</span></div>
                </div>
                <svg class="w-4 h-4 text-gray-300 absolute top-5 right-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

            <!-- Charts - LIGHT THEME COMPACT -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
                <!-- Power Chart - LIGHT COMPACT -->
                <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition border border-gray-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 bg-blue-500 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-gray-800">Power Consumption</h3>
                        </div>
                        <div class="flex items-center space-x-2 bg-gray-100 px-3 py-1 rounded-lg text-xs text-gray-600">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <span class="font-semibold">Last 2H</span>
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            </svg>
                        </div>
                    </div>
                    <div class="h-40 bg-gradient-to-br from-blue-50 to-white rounded-lg p-3 mb-3">
                        <canvas id="powerChart"></canvas>
                    </div>
                    <div class="grid grid-cols-3 gap-3 pt-3 border-t border-gray-100">
                        <div class="text-center">
                            <div class="text-xs text-gray-500 mb-0.5">Current</div>
                            <div class="text-lg font-bold text-blue-600"><?php echo e(number_format($powerLogs->first()->power_watts ?? 0, 0)); ?><span class="text-xs text-gray-400">W</span></div>
                        </div>
                        <div class="text-center">
                            <div class="text-xs text-gray-500 mb-0.5">Average</div>
                            <div class="text-lg font-bold text-blue-600"><?php echo e(number_format($powerLogs->avg('power_watts') ?? 0, 0)); ?><span class="text-xs text-gray-400">W</span></div>
                        </div>
                        <div class="text-center">
                            <div class="text-xs text-gray-500 mb-0.5">Peak</div>
                            <div class="text-lg font-bold text-blue-600"><?php echo e(number_format($powerLogs->max('power_watts') ?? 0, 0)); ?><span class="text-xs text-gray-400">W</span></div>
                        </div>
                    </div>
                </div>

                <!-- Activity List - LIGHT DENGAN SCROLL -->
                <div class="bg-white rounded-2xl p-5 shadow-sm hover:shadow-md transition border border-gray-200 flex flex-col" style="height: 320px;">
                    <div class="flex items-center justify-between mb-3 flex-shrink-0">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 bg-blue-500 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-base font-bold text-gray-800">Recent Activity</h3>
                        </div>
                        <div class="flex items-center space-x-2">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upcomingSchedules->count() > 0): ?>
                            <div class="px-2.5 py-1 bg-yellow-500 text-white text-xs font-bold rounded-lg"><?php echo e($upcomingSchedules->count()); ?> Pending</div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <div class="px-2.5 py-1 bg-blue-500 text-white text-xs font-bold rounded-lg"><?php echo e($activityLogs->count()); ?></div>
                        </div>
                    </div>
                    <!-- SCROLL AREA WITH FIXED HEIGHT -->
                    <div class="flex-1 overflow-y-auto custom-scroll-light pr-2 -mr-2">
                        <div class="space-y-2">
                            <!-- UPCOMING SCHEDULES (Pending) - Tampil di Atas -->
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($upcomingSchedules->isNotEmpty()): ?>
                                <div class="mb-3">
                                    <div class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2 px-1">Upcoming Schedules</div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $upcomingSchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <div class="flex items-start justify-between p-2.5 bg-gradient-to-r from-yellow-50 to-amber-50 rounded-xl hover:from-yellow-100 hover:to-amber-100 transition group cursor-pointer border border-yellow-200 mb-2">
                                        <div class="flex items-start space-x-2.5 flex-1 min-w-0">
                                            <!-- Clock Icon for Pending -->
                                            <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 bg-yellow-200 animate-pulse">
                                                <svg class="w-4 h-4 text-yellow-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                                </svg>
                                            </div>
                                            <div class="flex-1 min-w-0">
                                                <div class="flex items-center space-x-2 mb-0.5 flex-wrap">
                                                    <div class="text-xs font-bold text-gray-900"><?php echo e($schedule->scheduled_at->format('H:i:s')); ?></div>
                                                    <div class="px-2 py-0.5 bg-yellow-500 text-white text-[10px] font-bold rounded uppercase">Pending</div>
                                                    <div class="text-xs text-yellow-700 font-medium"><?php echo e($schedule->scheduled_at->diffForHumans()); ?></div>
                                                </div>
                                                <div class="text-xs text-gray-700 font-medium line-clamp-1">
                                                    🎵 <?php echo e($schedule->show->name ?? 'Unknown Show'); ?>

                                                </div>
                                            </div>
                                        </div>
                                        <svg class="w-4 h-4 text-yellow-400 group-hover:text-yellow-600 group-hover:translate-x-1 transition flex-shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                        </svg>
                                    </div>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                                
                                <!-- Separator -->
                                <div class="border-t border-gray-200 my-3"></div>
                                <div class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2 px-1">Recent Activity</div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            
                            <!-- ACTIVITY LOGS -->
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $activityLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <div class="flex items-start justify-between p-2.5 bg-gray-50 rounded-xl hover:bg-blue-50 transition group cursor-pointer border border-gray-100">
                                <div class="flex items-start space-x-2.5 flex-1 min-w-0">
                                    <!-- Icon based on activity type -->
                                    <div class="w-7 h-7 rounded-lg flex items-center justify-center flex-shrink-0 <?php echo e(str_contains(strtolower($log->description), 'schedule') ? 'bg-purple-100' : 
                                        (str_contains(strtolower($log->description), 'led') || str_contains(strtolower($log->description), 'light') ? 'bg-yellow-100' : 
                                        (str_contains(strtolower($log->description), 'pump') ? 'bg-blue-100' : 
                                        (str_contains(strtolower($log->description), 'esp32') || str_contains(strtolower($log->description), 'connect') ? 'bg-green-100' : 'bg-gray-100')))); ?>">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(str_contains(strtolower($log->description), 'schedule')): ?>
                                            <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                            </svg>
                                        <?php elseif(str_contains(strtolower($log->description), 'led') || str_contains(strtolower($log->description), 'light')): ?>
                                            <svg class="w-4 h-4 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                            </svg>
                                        <?php elseif(str_contains(strtolower($log->description), 'pump')): ?>
                                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                            </svg>
                                        <?php elseif(str_contains(strtolower($log->description), 'esp32') || str_contains(strtolower($log->description), 'connect')): ?>
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        <?php else: ?>
                                            <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <div class="flex items-center space-x-2 mb-0.5">
                                            <div class="text-xs font-bold text-gray-900"><?php echo e($log->created_at->format('H:i:s')); ?></div>
                                            <div class="w-1 h-1 bg-gray-300 rounded-full"></div>
                                            <div class="text-xs text-gray-400"><?php echo e($log->created_at->diffForHumans(['short' => true])); ?></div>
                                        </div>
                                        <div class="text-xs text-gray-600 line-clamp-2 leading-relaxed">
                                            <?php echo e(Str::limit($log->description, 80)); ?>

                                        </div>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-gray-300 group-hover:text-blue-500 group-hover:translate-x-1 transition flex-shrink-0 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <div class="flex items-center justify-center h-full text-gray-400">
                                <div class="text-center py-8">
                                    <svg class="w-12 h-12 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                                    </svg>
                                    <p class="text-sm">No activity data yet</p>
                                    <p class="text-xs text-gray-400 mt-1">Activities will appear here when you control the system</p>
                                </div>
                            </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Lazy load dashboard data after initial render for faster page load
document.addEventListener('DOMContentLoaded', function() {
    // Load full data after page is visible (300ms delay for smooth UX)
    setTimeout(() => {
        window.Livewire.find('<?php echo e($_instance->getId()); ?>').call('loadData');
    }, 300);
});

// Live Clock
function updateLiveClock() {
    const el = document.getElementById('live-clock');
    if (el) {
        const now = new Date();
        el.textContent = `${String(now.getHours()).padStart(2,'0')}:${String(now.getMinutes()).padStart(2,'0')}:${String(now.getSeconds()).padStart(2,'0')}`;
    }
}
setInterval(updateLiveClock, 1000);
updateLiveClock();

// Chart Init
document.addEventListener('livewire:init', () => {
    Livewire.hook('morph.updated', () => initPowerChart());
});
document.addEventListener('DOMContentLoaded', () => initPowerChart());

function initPowerChart() {
    const ctx = document.getElementById('powerChart');
    if (!ctx) return;
    
    if (window.powerChartInstance) window.powerChartInstance.destroy();
    
    const labels = <?php echo json_encode($powerLogs->pluck('created_at')->map(fn($d) => $d->format('H:i'))->reverse()->values(), 15, 512) ?>;
    const data = <?php echo json_encode($powerLogs->pluck('power_watts')->reverse()->values(), 15, 512) ?>;
    
    window.powerChartInstance = new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Power (W)',
                data: data,
                borderColor: '#3b82f6',
                backgroundColor: 'rgba(59, 130, 246, 0.15)',
                borderWidth: 2.5,
                tension: 0.4,
                fill: true,
                pointRadius: 0,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: '#3b82f6',
                pointHoverBorderColor: '#fff',
                pointHoverBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: 'rgba(255, 255, 255, 0.95)',
                    titleColor: '#1f2937',
                    bodyColor: '#3b82f6',
                    padding: 12,
                    cornerRadius: 8,
                    displayColors: false,
                    borderColor: '#e5e7eb',
                    borderWidth: 1,
                    titleFont: { size: 12, weight: 'bold' },
                    bodyFont: { size: 14, weight: 'bold' }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { 
                        color: 'rgba(59, 130, 246, 0.1)',
                        drawBorder: false
                    },
                    ticks: { 
                        color: '#9ca3af', 
                        font: { size: 11 },
                        padding: 8,
                        callback: function(value) {
                            return value + 'W';
                        }
                    }
                },
                x: {
                    grid: { display: false },
                    ticks: { 
                        color: '#9ca3af', 
                        font: { size: 11 }, 
                        maxTicksLimit: 10,
                        padding: 8
                    }
                }
            },
            interaction: {
                intersect: false,
                mode: 'index'
            }
        }
    });
}
</script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('styles'); ?>
<style>
.custom-scroll-light::-webkit-scrollbar {
    width: 5px;
}
.custom-scroll-light::-webkit-scrollbar-track {
    background: #f3f4f6;
    border-radius: 10px;
}
.custom-scroll-light::-webkit-scrollbar-thumb {
    background: #3b82f6;
    border-radius: 10px;
}
.custom-scroll-light::-webkit-scrollbar-thumb:hover {
    background: #2563eb;
}
</style>
<?php $__env->stopPush(); ?>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views/livewire/dashboard.blade.php ENDPATH**/ ?>