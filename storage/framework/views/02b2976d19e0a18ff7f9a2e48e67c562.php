<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>PT. Istana Mulia Teknologi</title>
    
    <!-- Custom Favicon -->
    <link rel="icon" type="image/png" href="<?php echo e(asset('image/image copy.png')); ?>">
    <link rel="shortcut icon" type="image/png" href="<?php echo e(asset('image/image copy.png')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('image/image copy.png')); ?>">
    
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::styles(); ?>

    <!-- Chart.js - Load before custom scripts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/nprogress@0.2.0/nprogress.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/nprogress@0.2.0/nprogress.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', 'Instrument Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        
        /* NProgress Loading Bar Customization - INSTANT MODE */
        #nprogress .bar {
            background: #3b82f6 !important;
            height: 2px !important; /* Thinner */
            opacity: 0.5 !important; /* More subtle */
        }
        #nprogress .peg {
            box-shadow: 0 0 10px #3b82f6, 0 0 5px #3b82f6 !important;
        }
        #nprogress .spinner-icon {
            display: none !important; /* Hide spinner */
        }
        
        /* Speed up NProgress animation */
        #nprogress {
            pointer-events: none;
        }
        
        #nprogress .bar {
            transition: width 0.1s !important; /* Faster transition */
        }
        
        /* INSTANT CLICK FEEDBACK - ALL BUTTONS */
        button, .cursor-pointer, [wire\\:click] {
            cursor: pointer !important;
            transition: all 0.15s ease !important;
            user-select: none;
        }
        
        button:active, .cursor-pointer:active, [wire\\:click]:active {
            transform: scale(0.97) !important;
        }
        
        /* Loading state untuk Livewire actions */
        [wire\\:loading] {
            opacity: 0.6;
            pointer-events: none;
        }
        
        /* Hover effect lebih responsif */
        button:hover, .cursor-pointer:hover {
            filter: brightness(1.05);
        }
        
        /* Spinner animation for audio loading */
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="bg-white h-screen overflow-hidden">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 border-r border-gray-800 flex flex-col h-screen overflow-hidden">
            <div class="p-6 border-b border-gray-800 flex-shrink-0">
                <div class="flex items-center space-x-3">
                    <div class="w-9 h-9 bg-blue-600 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-white">Air Mancur</h1>
                        <p class="text-xs text-gray-500">Control Panel</p>
                    </div>
                </div>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
                <a href="/" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2.5 rounded-lg transition cursor-pointer <?php echo e(request()->is('/') ? 'bg-gradient-to-r from-blue-600 to-indigo-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white'); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Dashboard</span>
                </a>

                <a href="/manual-control" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2.5 rounded-lg transition cursor-pointer <?php echo e(request()->is('manual-control') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white'); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path>
                    </svg>
                    <span class="font-medium text-sm">Manual Control</span>
                </a>

                <!-- Shows (Expandable) -->
                <div x-data="{ open: <?php echo e(request()->is('show-manager*') || request()->is('show/*') || request()->is('show-decoder-config') ? 'true' : 'false'); ?> }">
                    <button @click="open = !open" class="group flex items-center justify-between w-full px-3 py-2.5 rounded-lg transition cursor-pointer <?php echo e(request()->is('show-manager*') || request()->is('show/*') || request()->is('show-decoder-config') ? 'bg-gradient-to-r from-green-600 to-emerald-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white'); ?>">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span class="font-medium text-sm">📺 Shows</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    
                    <div x-show="open" x-collapse class="ml-6 mt-1 space-y-1">
                        <a href="/show-manager" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2 rounded-lg transition cursor-pointer <?php echo e(request()->is('show-manager*') || request()->is('show/*') ? 'bg-gray-800 text-white' : 'text-gray-500 hover:bg-gray-800 hover:text-white'); ?>">
                            <span class="text-xs">📋</span>
                            <span class="font-medium text-sm">Show Manager</span>
                        </a>
                        <a href="/show-decoder-config" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2 rounded-lg transition cursor-pointer <?php echo e(request()->is('show-decoder-config') ? 'bg-gray-800 text-white' : 'text-gray-500 hover:bg-gray-800 hover:text-white'); ?>">
                            <span class="text-xs">✨</span>
                            <span class="font-medium text-sm">Show Decoder Config</span>
                        </a>
                    </div>
                </div>

                <a href="/choreography-editor" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2.5 rounded-lg transition cursor-pointer <?php echo e(request()->is('choreography-editor') ? 'bg-gradient-to-r from-orange-600 to-red-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white'); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    <span class="font-medium text-sm">Editor</span>
                </a>

                <a href="/analytics" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2.5 rounded-lg transition cursor-pointer <?php echo e(request()->is('analytics') ? 'bg-gradient-to-r from-cyan-600 to-blue-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white'); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <span class="font-medium text-sm">Analytics</span>
                </a>

                <a href="/settings" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2.5 rounded-lg transition cursor-pointer <?php echo e(request()->is('settings') && !request()->is('settings/*') ? 'bg-gradient-to-r from-gray-600 to-gray-700 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white'); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span class="font-medium text-sm">Settings</span>
                </a>

                <a href="/settings/channels" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2.5 rounded-lg transition cursor-pointer <?php echo e(request()->is('settings/channels') ? 'bg-gradient-to-r from-purple-600 to-pink-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white'); ?>">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <span class="font-medium text-sm">Channel Config</span>
                </a>

                <!-- Decoder Config (Expandable) -->
                <div x-data="{ open: <?php echo e(request()->is('decoder-management') || request()->is('effect-tester') ? 'true' : 'false'); ?> }">
                    <button @click="open = !open" class="group flex items-center justify-between w-full px-3 py-2.5 rounded-lg transition cursor-pointer <?php echo e(request()->is('decoder-management') || request()->is('effect-tester') ? 'bg-gradient-to-r from-teal-600 to-cyan-600 text-white shadow-lg' : 'text-gray-400 hover:bg-gray-800 hover:text-white'); ?>">
                        <div class="flex items-center space-x-3">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"></path>
                            </svg>
                            <span class="font-medium text-sm">🔧 Decoder Config</span>
                        </div>
                        <svg class="w-4 h-4 transition-transform" :class="open ? 'rotate-180' : ''" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                        </svg>
                    </button>
                    
                    <div x-show="open" x-collapse class="ml-6 mt-1 space-y-1">
                        <a href="/decoder-management" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2 rounded-lg transition cursor-pointer <?php echo e(request()->is('decoder-management') ? 'bg-gray-800 text-white' : 'text-gray-500 hover:bg-gray-800 hover:text-white'); ?>">
                            <span class="text-xs">📦</span>
                            <span class="font-medium text-sm">Decoders</span>
                        </a>
                        <a href="/effect-tester" wire:navigate.hover class="group flex items-center space-x-3 px-3 py-2 rounded-lg transition cursor-pointer <?php echo e(request()->is('effect-tester') ? 'bg-gray-800 text-white' : 'text-gray-500 hover:bg-gray-800 hover:text-white'); ?>">
                            <span class="text-xs">✨</span>
                            <span class="font-medium text-sm">Effects</span>
                        </a>
                    </div>
                </div>
            </nav>

            <div class="p-4 border-t border-gray-800 flex-shrink-0 space-y-3">
                <!-- Quick Power Control -->
                <div class="px-3 py-3 bg-gray-800 rounded-lg">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-medium text-gray-400">Quick Control</span>
                    </div>
                    <div class="flex space-x-2">
                        <button onclick="quickPowerOn()" class="flex-1 px-3 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg text-xs font-semibold transition flex items-center justify-center space-x-1 cursor-pointer">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                            </svg>
                            <span>ON</span>
                        </button>
                        <button onclick="quickPowerOff()" class="flex-1 px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-xs font-semibold transition flex items-center justify-center space-x-1 cursor-pointer">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8 7a1 1 0 00-1 1v4a1 1 0 001 1h4a1 1 0 001-1V8a1 1 0 00-1-1H8z" clip-rule="evenodd"/>
                            </svg>
                            <span>OFF</span>
                        </button>
                    </div>
                </div>
                
                <!-- ESP32 Status -->
                <div id="esp32-status" class="px-3 py-2 bg-gray-800 rounded-lg">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <div id="esp32-indicator" class="w-2 h-2 bg-gray-600 rounded-full"></div>
                            <span class="text-xs font-medium text-gray-400">ESP32</span>
                        </div>
                        <span id="esp32-status-text" class="text-xs text-gray-500">Checking...</span>
                    </div>
                </div>
                
                <div class="flex items-center justify-between text-xs text-gray-500">
                    <span>v1.0.0</span>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto bg-gray-50 h-screen">
            <div class="max-w-7xl mx-auto p-6">
                <?php echo e($slot); ?>

            </div>
        </main>
    </div>

    <?php echo \Livewire\Mechanisms\FrontendAssets\FrontendAssets::scripts(); ?>

    <script>
        // Configure NProgress for INSTANT feel
        NProgress.configure({ 
            minimum: 0.08,
            easing: 'linear',
            speed: 100, // Very fast animation (default 200)
            trickle: true,
            trickleSpeed: 50, // Faster trickle
            showSpinner: false // No spinner
        });
        
        // Livewire Navigate Progress Bar
        document.addEventListener('livewire:navigating', () => {
            NProgress.start();
        });
        
        document.addEventListener('livewire:navigated', () => {
            NProgress.done(true); // Force complete immediately
        });
        
        // ESP32 Configuration - Global (use window scope to avoid duplicate declaration on Livewire navigation)
        window.ESP32_IP = window.ESP32_IP || '<?php echo e(config('esp32.ip', '192.168.100.223')); ?>';
        
        // Livewire Event Listeners for Toast Notifications
        document.addEventListener('livewire:init', () => {
            Livewire.on('success', (event) => {
                window.showNotification(event.message || 'Success!', 'success');
            });
            
            Livewire.on('error', (event) => {
                window.showNotification(event.message || 'Error occurred', 'error');
            });
            
            // Listen for show play event - COMPLETELY DISABLED
            // OLD system removed - show-manager.blade.php handles ALL schedule auto-play
            Livewire.on('play-show-audio', (event) => {
                console.log('⚠️ OLD play-show-audio event received - IGNORING');
                console.log('ℹ️ Schedule auto-play is handled by show-manager.blade.php');
                // Do absolutely nothing - new system handles everything
                return false;
            });
        });
        
        // Quick Power Control Functions - GLOBAL (via Laravel MQTT)
        window.quickPowerOn = function() {
            // Send to Laravel backend (will use MQTT)
            fetch('/api/quick-control/on', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                window.showNotification('All lights turned ON via MQTT', 'success');
            })
            .catch(error => {
                console.error('Quick ON error:', error);
                window.showNotification('Failed to turn ON', 'error');
            });
        };

        window.quickPowerOff = function() {
            // Send to Laravel backend (will use MQTT)
            fetch('/api/quick-control/off', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            })
            .then(response => response.json())
            .then(data => {
                window.showNotification('All lights turned OFF via MQTT', 'success');
            })
            .catch(error => {
                console.error('Quick OFF error:', error);
                window.showNotification('Failed to turn OFF', 'error');
            });
        };
        
        // ========================================
        // RGB CHANNEL CONTROL - GLOBAL FUNCTIONS
        // ========================================
        let strobeInterval = null;
        let strobeOn = false;
        
        // Get RGB values directly from sliders
        function getRGBFromSliders() {
            const rSlider = document.querySelector('input[wire\\:model\\.live="testR"]');
            const gSlider = document.querySelector('input[wire\\:model\\.live="testG"]');
            const bSlider = document.querySelector('input[wire\\:model\\.live="testB"]');
            const brightnessSlider = document.querySelector('input[wire\\:model\\.live="brightness"]');
            
            const r = parseInt(rSlider?.value || 0);
            const g = parseInt(gSlider?.value || 0);
            const b = parseInt(bSlider?.value || 0);
            const brightness = parseInt(brightnessSlider?.value || 100);
            
            const adjustedR = Math.floor(r * brightness / 100);
            const adjustedG = Math.floor(g * brightness / 100);
            const adjustedB = Math.floor(b * brightness / 100);
            
            return { r: adjustedR, g: adjustedG, b: adjustedB, brightness };
        }
        
        // APPLY RGB
        window.applyRGBFast = function() {
            try {
                const rgb = getRGBFromSliders();
                
                // Get decoder and channel from Livewire wire:model (use data attributes)
                // Find the selected option in channel dropdown
                const channelSelect = document.querySelector('select[wire\\:model\\.live="selectedLightId"]');
                if (!channelSelect || !channelSelect.value) {
                    window.showNotification('❌ No channel selected', 'error');
                    return;
                }
                
                // Get the selected option's text (format: "001 - lampu kanan")
                const selectedText = channelSelect.options[channelSelect.selectedIndex].text;
                const channelNumber = parseInt(selectedText.split(' - ')[0]); // Extract "001" → 1
                
                // Calculate decoder and channel from channel number
                // CH 001-004 → Decoder 1, CH 1-4
                // CH 005-028 → Decoder 2, CH 1-24
                let decoder, channel;
                
                if (channelNumber <= 4) {
                    decoder = 1;
                    channel = channelNumber;
                } else {
                    decoder = 2;
                    channel = channelNumber - 4;
                }
                
                console.log(`🚀 Apply RGB(${rgb.r},${rgb.g},${rgb.b}) to Decoder ${decoder} Channel ${channel} (CH ${channelNumber})`);
                
                // Send with decoder + channel (updated ESP32 format)
                fetch(`http://${window.ESP32_IP}/api/channel/color`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ decoder: decoder, channel: channel, r: rgb.r, g: rgb.g, b: rgb.b })
                }).then(() => {
                    console.log('✅ RGB sent to ESP32');
                    window.showNotification(`✅ RGB Applied to Ch ${channelNumber}!`, 'success');
                }).catch(err => {
                    console.error('❌ Apply failed:', err);
                    window.showNotification('❌ ESP32 Error', 'error');
                });
            } catch (e) {
                console.error('Function error:', e);
                window.showNotification('❌ Error: ' + e.message, 'error');
            }
        };
        
        // START STROBE
        window.startStrobeFast = function() {
            try {
                const rgb = getRGBFromSliders();
                const speed = parseInt(document.getElementById('speed-slider')?.value || 5);
                const delayMs = 1050 - (speed * 100);
                
                // Get decoder and channel from channel dropdown
                const channelSelect = document.querySelector('select[wire\\:model\\.live="selectedLightId"]');
                if (!channelSelect || !channelSelect.value) {
                    window.showNotification('❌ No channel selected', 'error');
                    return;
                }
                
                const selectedText = channelSelect.options[channelSelect.selectedIndex].text;
                const channelNumber = parseInt(selectedText.split(' - ')[0]);
                
                let decoder, channel;
                
                if (channelNumber <= 4) {
                    decoder = 1;
                    channel = channelNumber;
                } else {
                    decoder = 2;
                    channel = channelNumber - 4;
                }
                
                console.log(`⚡ Strobe START: ${delayMs}ms, RGB(${rgb.r},${rgb.g},${rgb.b}), Decoder ${decoder} Ch ${channel}`);
                
                if (strobeInterval) clearInterval(strobeInterval);
                
                strobeInterval = setInterval(() => {
                    strobeOn = !strobeOn;
                    const sendR = strobeOn ? rgb.r : 0;
                    const sendG = strobeOn ? rgb.g : 0;
                    const sendB = strobeOn ? rgb.b : 0;
                    
                    // Send with decoder + channel (updated ESP32 format)
                    fetch(`http://${window.ESP32_IP}/api/channel/color`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ decoder: decoder, channel: channel, r: sendR, g: sendG, b: sendB })
                    }).catch(() => {});
                }, delayMs);
                
                window.showNotification(`⚡ Strobe Started on Ch ${channelNumber}!`, 'success');
            } catch (e) {
                console.error('Strobe error:', e);
                window.showNotification('❌ Error: ' + e.message, 'error');
            }
        };
        
        // STOP EFFECT
        window.stopStrobeFast = function() {
            if (strobeInterval) {
                clearInterval(strobeInterval);
                strobeInterval = null;
                strobeOn = false;
                
                fetch(`http://${window.ESP32_IP}/api/channel/color`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ channel: 1, r: 0, g: 0, b: 0 })
                }).catch(() => {});
                
                window.showNotification('⛔ Stopped!', 'success');
                console.log('⛔ Strobe STOPPED');
            }
        };
        
        // RESET RGB
        window.resetRGBFast = function() {
            const rSlider = document.querySelector('input[wire\\:model\\.live="testR"]');
            const gSlider = document.querySelector('input[wire\\:model\\.live="testG"]');
            const bSlider = document.querySelector('input[wire\\:model\\.live="testB"]');
            
            if (rSlider) rSlider.value = 0;
            if (gSlider) gSlider.value = 0;
            if (bSlider) bSlider.value = 0;
            
            if (rSlider) rSlider.dispatchEvent(new Event('input', { bubbles: true }));
            if (gSlider) gSlider.dispatchEvent(new Event('input', { bubbles: true }));
            if (bSlider) bSlider.dispatchEvent(new Event('input', { bubbles: true }));
            
            window.showNotification('🔄 RGB Reset', 'success');
            console.log('🔄 RGB Reset');
        };
        
        // Update speed display
        window.updateSpeedDisplay = function(value) {
            const display = document.getElementById('speed-value');
            if (display) {
                display.textContent = value + '/10';
            }
        };

        window.showNotification = function(message, type) {
            const notification = document.createElement('div');
            notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg text-white font-medium z-50 ${
                type === 'success' ? 'bg-green-600' : 'bg-red-600'
            }`;
            notification.textContent = message;
            document.body.appendChild(notification);
            
            setTimeout(() => {
                notification.style.opacity = '0';
                notification.style.transition = 'opacity 0.3s';
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        };

        // ESP32 Status Check
        function checkESP32Status() {
            fetch('/api/esp32/status')
                .then(response => response.json())
                .then(data => {
                    const indicator = document.getElementById('esp32-indicator');
                    const statusText = document.getElementById('esp32-status-text');
                    
                    // Check if elements exist (might not exist on all pages)
                    if (!indicator || !statusText) {
                        return;
                    }
                    
                    if (data.online) {
                        indicator.classList.remove('bg-gray-600', 'bg-red-500');
                        indicator.classList.add('bg-green-500');
                        statusText.textContent = 'Online';
                        statusText.classList.remove('text-gray-500', 'text-red-400');
                        statusText.classList.add('text-green-400');
                    } else {
                        indicator.classList.remove('bg-gray-600', 'bg-green-500');
                        indicator.classList.add('bg-red-500');
                        statusText.textContent = 'Offline';
                        statusText.classList.remove('text-gray-500', 'text-green-400');
                        statusText.classList.add('text-red-400');
                    }
                })
                .catch(() => {
                    const indicator = document.getElementById('esp32-indicator');
                    const statusText = document.getElementById('esp32-status-text');
                    
                    // Check if elements exist
                    if (!indicator || !statusText) {
                        return;
                    }
                    
                    indicator.classList.remove('bg-green-500', 'bg-red-500');
                    indicator.classList.add('bg-gray-600');
                    statusText.textContent = 'Unknown';
                    statusText.classList.remove('text-green-400', 'text-red-400');
                    statusText.classList.add('text-gray-500');
                });
        }

        // Auto Scheduler - DISABLED (handled by show-manager.blade.php)
        // The show-manager page has its own scheduler with pause/resume
        // No need for global scheduler anymore
        
        // Pause/Resume scheduler functions (kept for compatibility)
        window.pauseScheduler = () => {
            window.schedulerPaused = true;
            console.log('⏸️ Scheduler PAUSED (global flag)');
        };
        window.resumeScheduler = () => {
            window.schedulerPaused = false;
            console.log('▶️ Scheduler RESUMED (global flag)');
        };

        // Check for auto-play shows every 5 seconds (CRITICAL for show playback!)
        let lastPlayedShowId = null;
        
        // OLD auto-play check - DISABLED
        // show-manager.blade.php now handles ALL schedule checking & auto-play
        function checkForAutoPlayShow() {
            // Do nothing - new system in show-manager.blade.php handles this
            console.log('⚠️ OLD checkForAutoPlayShow called - DISABLED');
        }
        
        // Don't start the interval anymore
        // checkForAutoPlayShow();
        // setInterval(checkForAutoPlayShow, 5000);
        
        // Auto-update schedule counters ONLY on show-manager page
        if (window.location.pathname === '/show-manager') {
            function updateScheduleCounters() {
                const counterElements = document.querySelectorAll('[data-schedule-counter]');
                if (counterElements.length === 0) return;
                
                counterElements.forEach(element => {
                    const showId = element.getAttribute('data-schedule-counter');
                    
                    fetch(`/api/show/${showId}/pending-count`)
                        .then(response => response.json())
                        .then(data => {
                            const currentCount = parseInt(element.textContent) || 0;
                            const newCount = data.count || 0;
                            
                            if (currentCount !== newCount) {
                                console.log(`📊 Show #${showId} counter: ${currentCount} → ${newCount}`);
                                element.textContent = newCount;
                                
                                element.style.transform = 'scale(1.3)';
                                element.style.transition = 'transform 0.3s';
                                setTimeout(() => { element.style.transform = 'scale(1)'; }, 300);
                            }
                        })
                        .catch(err => console.error('Error updating counter:', err));
                });
            }
            
            setTimeout(() => {
                updateScheduleCounters();
                setInterval(updateScheduleCounters, 15000);
            }, 5000);
        }

        // Function to play audio file
        function playAudioFromUrl(url, showName) {
            try {
                const audio = new Audio(url);
                audio.volume = 1.0;
                
                audio.play()
                    .then(() => {
                        console.log('🎵 Playing:', showName);
                        showNotification(`🎵 Playing: ${showName}`, 'success');
                    })
                    .catch(error => {
                        console.error('Audio play error:', error);
                        showNotification(`⚠️ Audio failed: ${error.message}`, 'error');
                    });
                    
                audio.addEventListener('ended', () => {
                    console.log('✓ Audio playback finished - turning off lights');
                    // Turn off lights when music ends
                    fetch(`http://${window.ESP32_IP}/api/all/off`, {
                        method: 'POST',
                        mode: 'no-cors'
                    }).then(() => {
                        console.log('✅ Lights turned off');
                        showNotification('Show finished - lights off', 'success');
                    }).catch(err => {
                        console.warn('Failed to turn off lights:', err);
                    });
                });
            } catch (error) {
                console.error('Audio error:', error);
            }
        }
        
        // Execute keyframe (global function untuk audio sync)
        function executeKeyframeGlobal(keyframe, currentTimeMs) {
            const timeFormatted = `${Math.floor(currentTimeMs/1000/60)}:${String(Math.floor((currentTimeMs/1000)%60)).padStart(2,'0')}`;
            console.log(`⏰ [${timeFormatted}] Executing keyframe:`, keyframe);

            if (keyframe.type === 'effect') {
                const effectId = keyframe.data.effect_id;
                const speed = keyframe.data.speed || 50;
                const brightness = keyframe.data.brightness || 100;
                const effectName = keyframe.data.effect_name || 'Unknown';

                console.log(`→ Effect ID ${effectId} (${effectName}) - Speed: ${speed}%, Brightness: ${brightness}%`);

                // Stop current effect first
                fetch(`http://${window.ESP32_IP}/api/effect/stop`, { method: 'POST', mode: 'no-cors' })
                    .then(() => {
                        // Set speed
                        return fetch(`http://${window.ESP32_IP}/api/effect/speed`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ speed: speed }),
                            mode: 'no-cors'
                        });
                    })
                    .then(() => {
                        // Set brightness
                        return fetch(`http://${window.ESP32_IP}/api/effect/brightness`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ brightness: brightness }),
                            mode: 'no-cors'
                        });
                    })
                    .then(() => {
                        // Wait a bit then start effect
                        return new Promise(resolve => setTimeout(resolve, 100));
                    })
                    .then(() => {
                        return fetch(`http://${window.ESP32_IP}/api/effect/start`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ effect: effectId }),
                            mode: 'no-cors'
                        });
                    })
                    .then(() => {
                        console.log(`  ✅ Effect ${effectId} (${effectName}) started!`);
                    })
                    .catch(err => console.error(`  ❌ Error executing effect ${effectId}:`, err));

            } else if (keyframe.type === 'led') {
                const red = keyframe.data.red || 0;
                const green = keyframe.data.green || 0;
                const blue = keyframe.data.blue || 0;

                console.log(`→ LED RGB(${red}, ${green}, ${blue})`);

                // Stop effect first
                fetch(`http://${window.ESP32_IP}/api/effect/stop`, { method: 'POST', mode: 'no-cors' });

                // Set color on all channels
                for (let channel = 1; channel <= 4; channel++) {
                    fetch(`http://${window.ESP32_IP}/api/channel/color`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ channel: channel, red: red, green: green, blue: blue }),
                        mode: 'no-cors'
                    }).catch(err => console.error(`Channel ${channel} error:`, err));
                }

            } else if (keyframe.type === 'pump') {
                const pumpId = keyframe.data.pump_id || 1;
                const speed = keyframe.data.speed || 0;

                console.log(`→ Pump ${pumpId} at ${speed}%`);

                fetch(`http://${window.ESP32_IP}/api/pump/control`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ pump_id: pumpId, speed: speed }),
                    mode: 'no-cors'
                }).catch(err => console.error('Pump error:', err));
            }
        }

        // Enhanced function for scheduled shows - DISABLED (moved to show-manager.blade.php)
        function playScheduledShowSync(showId, audioUrl, lightDelay = 0) {
            console.log('⚠️ OLD playScheduledShowSync called - this is deprecated');
            console.log('ℹ️ New system in show-manager.blade.php handles schedule auto-play');
            // Do nothing - new system handles this
            return;
        }
        
        // Global audio player instance - persist across navigation
        window.globalAudioPlayer = null;
        
        // Play audio with keyframe synchronization
        function playAudioWithKeyframeSync(showId, audioUrl, keyframes, lightDelay = 0) {
            // Stop existing audio if any
            if (window.globalAudioPlayer) {
                console.log('Stopping previous audio...');
                window.globalAudioPlayer.pause();
                window.globalAudioPlayer = null;
            }
            
            // REMOVED: Show loading notification (annoying popup)
            // showNotification('⏳ Loading audio...', 'success');
            
            const audio = new Audio(audioUrl);
            audio.volume = 1.0;
            audio.preload = 'auto';
            audio.crossOrigin = 'anonymous'; // Help with CORS
            
            // Store globally so it persists across page navigation
            window.globalAudioPlayer = audio;
            
            const executedKeyframes = new Set();
            let loadTimeout;
            
            console.log('⏳ Preloading audio from:', audioUrl);
            
            // Force load by calling load()
            audio.load();
            
            // Create mini player UI
            let miniPlayer = document.getElementById('mini-audio-player');
            if (!miniPlayer) {
                miniPlayer = document.createElement('div');
                miniPlayer.id = 'mini-audio-player';
                miniPlayer.style.cssText = 'position:fixed;bottom:20px;right:20px;background:#1f2937;color:white;padding:15px 20px;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.5);z-index:9999;min-width:300px;font-family:Inter,sans-serif;';
                document.body.appendChild(miniPlayer);
            }
            
            // Show mini player (no loading text, will update when audio starts)
            miniPlayer.innerHTML = '<div style="display:flex;align-items:center;gap:10px;"><div style="width:20px;height:20px;border:3px solid #fff;border-top-color:transparent;border-radius:50%;animation:spin 0.8s linear infinite;"></div><span>Preparing...</span></div>';
            
            // AGGRESSIVE AUTO-CLOSE: Remove popup after 3 seconds MAX (prevent stuck)
            const preparingTimeout = setTimeout(() => {
                const stillExists = document.getElementById('mini-audio-player');
                if (stillExists) {
                    console.log('[Audio Player] ⏱️ Auto-removing preparing popup after 3s');
                    stillExists.remove();
                }
            }, 3000); // Only 3 seconds, then force remove
            
            // Timeupdate event for keyframe sync
            audio.addEventListener('timeupdate', function() {
                const currentTimeMs = Math.floor(audio.currentTime * 1000);
                
                keyframes.forEach((keyframe, index) => {
                    // Trigger 50ms early for perfect sync (compensate for execution time)
                    if (!executedKeyframes.has(index) && currentTimeMs >= keyframe.timestamp - 50) {
                        executedKeyframes.add(index);
                        executeKeyframeGlobal(keyframe, currentTimeMs);
                    }
                });
            });
            
            // Try to play as soon as we have enough data (faster than canplaythrough)
            audio.addEventListener('canplay', function onCanPlay() {
                console.log('✅ Audio buffered enough! Starting playback...');
                clearTimeout(loadTimeout);
                clearTimeout(preparingTimeout); // Clear the auto-close timeout
                
                audio.play()
                    .then(() => {
                        console.log('🎵 Audio playing!');
                        showNotification(`🎵 Playing Show #${showId}`, 'success');
                        updateMiniPlayer(audio, showId);
                        
                        // Turn on lights IMMEDIATELY when audio starts
                        console.log('💡 Triggering lights with audio...');
                        fetch(`http://${window.ESP32_IP}/api/all/on`, { method: 'POST', mode: 'no-cors' })
                            .then(() => console.log('✅ Lights ON'));
                    })
                    .catch(error => {
                        console.error('Audio play error:', error);
                        showNotification(`⚠️ Click screen to enable audio`, 'error');
                    });
                
                audio.removeEventListener('canplay', onCanPlay);
            }, { once: true });
            
            // Timeout fallback (if loading takes too long)
            loadTimeout = setTimeout(() => {
                console.warn('⚠️ Audio taking too long to load, forcing play...');
                audio.play().catch(err => {
                    showNotification('Audio loading slow, please wait...', 'error');
                });
            }, 3000);
            
            // Auto-off lights when music ends
            audio.addEventListener('ended', () => {
                console.log('✓ Audio finished - turning off lights');
                fetch(`http://${window.ESP32_IP}/api/all/off`, { method: 'POST', mode: 'no-cors' })
                    .then(() => {
                        console.log('💡 Lights OFF');
                        showNotification('Show finished', 'success');
                    });
                
                const player = document.getElementById('mini-audio-player');
                if (player) player.remove();
                
                window.globalAudioPlayer = null;
            });
            
            // Handle loading errors
            audio.addEventListener('error', (e) => {
                console.error('Audio loading error:', e);
                showNotification('Failed to load audio file', 'error');
                window.globalAudioPlayer = null;
            });
        }
        
        // Update mini player display
        function updateMiniPlayer(audio, showId) {
            const miniPlayer = document.getElementById('mini-audio-player');
            if (!miniPlayer) return;
            
            function formatTime(seconds) {
                const mins = Math.floor(seconds / 60);
                const secs = Math.floor(seconds % 60);
                return `${mins}:${secs.toString().padStart(2, '0')}`;
            }
            
            function updateTime() {
                if (audio.paused || audio.ended) return;
                
                const current = formatTime(audio.currentTime);
                const total = formatTime(audio.duration || 0);
                const progress = (audio.currentTime / audio.duration) * 100;
                
                miniPlayer.innerHTML = `
                    <div style="display:flex;align-items:center;gap:12px;">
                        <div style="width:40px;height:40px;background:#3b82f6;border-radius:8px;display:flex;align-items:center;justify-content:center;">
                            <svg style="width:20px;height:20px;" fill="white" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </div>
                        <div style="flex:1;">
                            <div style="font-weight:600;font-size:14px;margin-bottom:2px;">Show #${showId}</div>
                            <div style="font-size:12px;color:#9ca3af;">🎵 Playing</div>
                        </div>
                    </div>
                    <div style="background:#374151;height:4px;border-radius:2px;overflow:hidden;margin:10px 0 6px;">
                        <div style="background:#3b82f6;height:100%;width:${progress}%;transition:width 0.3s;"></div>
                    </div>
                    <div style="display:flex;justify-content:space-between;font-size:12px;color:#9ca3af;">
                        <span>${current}</span>
                        <span>${total}</span>
                    </div>
                `;
                
                requestAnimationFrame(updateTime);
            }
            
            updateTime();
        }
        
        // Global light delay setting (in milliseconds)
        // PERFECT SYNC: Audio dan lampu start bersamaan
        // 0ms = NO DELAY, simultaneous start
        const LIGHT_DELAY_MS = 0; // ⚡ PERFECT SYNC - Audio + Lights start together
        
        // Audio system initialization flag
        let audioSystemReady = false;
        
        // Initialize audio system on first user interaction
        function initAudioSystem() {
            if (audioSystemReady) return;
            
            // Create and play silent audio to unlock browser autoplay
            const silentAudio = new Audio('data:audio/wav;base64,UklGRigAAABXQVZFZm10IBIAAAABAAEARKwAAIhYAQACABAAAABkYXRhAgAAAAEA');
            silentAudio.play()
                .then(() => {
                    audioSystemReady = true;
                    console.log('✅ Audio system initialized and ready');
                    showNotification('Audio system ready!', 'success');
                })
                .catch(err => {
                    console.warn('Audio system init failed:', err);
                });
        }
        
        // Auto-init on any user click
        document.addEventListener('click', initAudioSystem, { once: true });
        
        // SCHEDULE MODAL FUNCTIONS - NO RELOAD VERSION
        let isSubmittingSchedule = false;
        
        window.openScheduleModal = function(showId, showName) {
            console.log('Opening schedule modal for:', showId, showName);
            
            // Set default to 5 minutes from now
            const now = new Date();
            now.setMinutes(now.getMinutes() + 5);
            
            const date = now.toISOString().split('T')[0];
            const time = now.toTimeString().slice(0, 5);
            
            document.getElementById('schedule-show-id-input').value = showId;
            document.getElementById('schedule-show-name-input').value = showName;
            document.getElementById('schedule-date-input').value = date;
            document.getElementById('schedule-time-input').value = time;
            document.getElementById('schedule-modal-wrapper').style.display = 'flex';
        };
        
        window.closeScheduleModal = function() {
            document.getElementById('schedule-modal-wrapper').style.display = 'none';
            isSubmittingSchedule = false;
        };
        
        window.submitScheduleModal = async function() {
            // PREVENT DOUBLE SUBMIT
            if (isSubmittingSchedule) {
                console.log('Already submitting, ignoring click');
                return;
            }
            
            isSubmittingSchedule = true;
            
            const showId = document.getElementById('schedule-show-id-input').value;
            const showName = document.getElementById('schedule-show-name-input').value;
            const date = document.getElementById('schedule-date-input').value;
            const time = document.getElementById('schedule-time-input').value;
            
            console.log('Submitting schedule:', showId, date, time);
            
            // Disable button visually
            const submitBtn = document.getElementById('submit-schedule-btn');
            submitBtn.disabled = true;
            submitBtn.style.opacity = '0.5';
            submitBtn.textContent = '⏳ Menjadwalkan...';
            
            try {
                const response = await fetch('/api/schedule/create', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                    },
                    body: JSON.stringify({
                        show_id: showId,
                        date: date,
                        time: time
                    })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    console.log('✅ Schedule created!', data);
                    
                    // UPDATE COUNTER DIRECTLY IN DOM - NO RELOAD!
                    const counterElement = document.querySelector(`[data-schedule-counter="${showId}"]`);
                    if (counterElement) {
                        const currentCount = parseInt(counterElement.textContent) || 0;
                        counterElement.textContent = currentCount + 1;
                        console.log('✅ Counter updated from', currentCount, 'to', currentCount + 1);
                        
                        // Add animation
                        counterElement.style.transform = 'scale(1.3)';
                        counterElement.style.transition = 'transform 0.3s';
                        setTimeout(() => {
                            counterElement.style.transform = 'scale(1)';
                        }, 300);
                    }
                    
                    // Show notification
                    window.showNotification(`✅ ${showName} dijadwalkan untuk ${time}`, 'success');
                    
                    // Close modal
                    window.closeScheduleModal();
                    
                    // Reset button
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.textContent = '✓ Jadwalkan';
                } else {
                    console.error('Failed:', data.message);
                    window.showNotification('❌ Error: ' + data.message, 'error');
                    
                    // Reset button
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.textContent = '✓ Jadwalkan';
                    isSubmittingSchedule = false;
                }
            } catch (error) {
                console.error('Error:', error);
                showNotification('❌ Error: ' + error.message, 'error');
                
                // Reset button
                submitBtn.disabled = false;
                submitBtn.style.opacity = '1';
                submitBtn.textContent = '✓ Jadwalkan';
                isSubmittingSchedule = false;
            }
        };
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\layouts\app.blade.php ENDPATH**/ ?>