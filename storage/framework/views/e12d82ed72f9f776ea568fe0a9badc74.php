<div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50"
     x-data="{ 
         showEditModal: false,
         showAddModal: false,
         editKeyframe: { data: { speed: 50, brightness: 100 } },
         editIndex: -1,
         newEffectId: 1,
         newEffectName: 'Rainbow',
         newTime: '',
         newSpeed: 50,
         newBrightness: 100
     }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header with Back Button -->
        <div class="mb-6">
            <div class="flex items-center space-x-4 mb-4">
                <a href="/show-manager" wire:navigate 
                   class="inline-flex items-center justify-center w-10 h-10 bg-white hover:bg-gray-50 border-2 border-gray-200 rounded-xl transition-all duration-200 hover:border-blue-500 group cursor-pointer">
                    <svg class="w-5 h-5 text-gray-600 group-hover:text-blue-600 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                </a>
                <div class="flex-1">
                    <h1 class="text-3xl font-bold text-gray-900 mb-1"><?php echo e($show->name); ?></h1>
                    <p class="text-gray-600">Show Details & Keyframes Timeline</p>
                </div>
            </div>
        </div>

        <!-- Active Schedules Info -->
        <?php
            $activeSchedules = $show->schedules()->where('status', 'pending')->orderBy('scheduled_at')->get();
        ?>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeSchedules->isNotEmpty()): ?>
        <div class="bg-gradient-to-r from-green-500 to-emerald-600 rounded-2xl shadow-lg border-2 border-green-400 p-6 mb-6 text-white">
            <div class="flex items-center mb-4">
                <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center mr-3">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <h3 class="text-xl font-bold">📅 Jadwal Aktif</h3>
                    <p class="text-green-100 text-sm">Show ini akan diputar otomatis pada waktu berikut:</p>
                </div>
            </div>
            <div class="space-y-2">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activeSchedules; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $schedule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4 border border-white/30">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white rounded-lg px-4 py-2">
                                <p class="text-2xl font-bold text-gray-900"><?php echo e($schedule->scheduled_at->format('H:i')); ?></p>
                                <p class="text-xs text-gray-600 font-medium"><?php echo e($schedule->scheduled_at->format('d M Y')); ?></p>
                            </div>
                            <div>
                                <p class="font-bold text-white"><?php echo e($schedule->scheduled_at->format('l, d F Y')); ?></p>
                                <p class="text-green-100 text-sm"><?php echo e($schedule->scheduled_at->diffForHumans()); ?></p>
                            </div>
                        </div>
                        <button type="button"
                                wire:click="cancelSchedule(<?php echo e($schedule->id); ?>)"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-50"
                                class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold transition cursor-pointer active:scale-95">
                            <span wire:loading.remove wire:target="cancelSchedule(<?php echo e($schedule->id); ?>)">❌ Cancel</span>
                            <span wire:loading wire:target="cancelSchedule(<?php echo e($schedule->id); ?>)">...</span>
                        </button>
                    </div>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Show Info Card -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </span>
                Show Information
            </h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-5 border border-blue-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-blue-700">Duration</span>
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-900 mb-1"><?php echo e(gmdate('i:s', $show->duration)); ?></p>
                    <p class="text-sm text-blue-700"><?php echo e($show->duration); ?> seconds</p>
                </div>
                
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-5 border border-green-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-green-700">Keyframes</span>
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z"></path>
                        </svg>
                    </div>
                    <p class="text-3xl font-bold text-gray-900 mb-1"><?php echo e($keyframes->count()); ?></p>
                    <p class="text-sm text-green-700">
                        <?php echo e($keyframes->where('type', 'effect')->count()); ?> Effects + 
                        <?php echo e($keyframes->where('type', 'led')->count()); ?> LED + 
                        <?php echo e($keyframes->where('type', 'pump')->count()); ?> Pump
                    </p>
                </div>
                
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-5 border border-purple-200">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-purple-700">Created</span>
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-gray-900 mb-1"><?php echo e($show->created_at->format('M d, Y')); ?></p>
                    <p class="text-sm text-purple-700"><?php echo e($show->created_at->diffForHumans()); ?></p>
                </div>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($show->description): ?>
            <div class="bg-gray-50 rounded-xl p-4 border border-gray-200">
                <p class="text-sm font-medium text-gray-700 mb-1">Description</p>
                <p class="text-gray-600"><?php echo e($show->description); ?></p>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <!-- Audio Player -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($show->audio_file): ?>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-3">Audio Player with Synchronized Effects</label>
            <div class="bg-gray-50 border border-gray-300 rounded-lg p-4">
                <div class="flex items-center space-x-3 mb-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"></path>
                    </svg>
                    <span class="text-sm text-gray-700 font-medium flex-1"><?php echo e(basename($show->audio_file)); ?></span>
                </div>
                <audio controls class="w-full" id="audioPlayer">
                    <source src="/api/audio/<?php echo e(basename($show->audio_file)); ?>" type="audio/mpeg">
                    Your browser does not support the audio element.
                </audio>
                <div class="mt-3 text-xs text-gray-600 bg-blue-50 border border-blue-200 rounded p-2">
                    ℹ️ Play audio untuk trigger effects otomatis sesuai waktu di lagu
                </div>

                <!-- Debug: Test Effect Buttons -->
                <details class="mt-3">
                    <summary class="cursor-pointer text-xs font-medium text-gray-700 hover:text-blue-600">🔧 Debug: Test Effect Manual</summary>
                    <div class="mt-2 grid grid-cols-3 gap-2">
                        <button onclick="testEffect(1, 'Rainbow')" class="px-2 py-1 bg-gradient-to-r from-red-400 to-blue-400 text-white rounded text-xs font-semibold cursor-pointer">1-Rainbow</button>
                        <button onclick="testEffect(2, 'Strobe')" class="px-2 py-1 bg-gray-800 text-white rounded text-xs font-semibold cursor-pointer">2-Strobe</button>
                        <button onclick="testEffect(3, 'Fade')" class="px-2 py-1 bg-indigo-600 text-white rounded text-xs font-semibold cursor-pointer">3-Fade</button>
                        <button onclick="testEffect(4, 'Chase')" class="px-2 py-1 bg-emerald-600 text-white rounded text-xs font-semibold cursor-pointer">4-Chase</button>
                        <button onclick="testEffect(5, 'Blink')" class="px-2 py-1 bg-amber-600 text-white rounded text-xs font-semibold cursor-pointer">5-Blink</button>
                        <button onclick="testEffect(6, 'Wave')" class="px-2 py-1 bg-blue-600 text-white rounded text-xs font-semibold cursor-pointer">6-Wave</button>
                        <button onclick="testEffect(7, 'Fire')" class="px-2 py-1 bg-red-600 text-white rounded text-xs font-semibold cursor-pointer">7-Fire</button>
                        <button onclick="testEffect(8, 'Ocean')" class="px-2 py-1 bg-cyan-600 text-white rounded text-xs font-semibold cursor-pointer">8-Ocean</button>
                        <button onclick="testEffect(9, 'Police')" class="px-2 py-1 bg-gradient-to-r from-red-600 to-blue-600 text-white rounded text-xs font-semibold cursor-pointer">9-Police</button>
                    </div>
                    <button onclick="stopAllEffects()" class="mt-2 w-full px-2 py-1 bg-red-600 hover:bg-red-700 text-white rounded text-xs font-semibold cursor-pointer">⏹️ Stop All</button>
                </details>
            </div>
        </div>

        <script>
            const SHOW_ESP32_IP = window.ESP32_IP || '<?php echo e(config("esp32.ip", "192.168.100.223")); ?>';

            // Test effect manual
            function testEffect(effectId, effectName) {
                console.log(`Testing Effect ${effectId} (${effectName})`);
                
                fetch(`http://${SHOW_ESP32_IP}/api/effect/stop`, {
                    method: 'POST',
                    mode: 'no-cors'
                }).then(() => {
                    console.log('Stopped previous effect');
                    return new Promise(resolve => setTimeout(resolve, 100));
                }).then(() => {
                    return fetch(`http://${SHOW_ESP32_IP}/api/effect/start`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ effect: effectId }),
                        mode: 'no-cors'
                    });
                }).then(() => {
                    console.log(`✅ Effect ${effectId} (${effectName}) started`);
                    alert(`Testing: Effect ${effectId} - ${effectName}\nCek apakah effect yang muncul sesuai?`);
                }).catch(err => console.error('Error:', err));
            }

            function stopAllEffects() {
                console.log('Stopping all effects');
                fetch(`http://${SHOW_ESP32_IP}/api/effect/stop`, {
                    method: 'POST',
                    mode: 'no-cors'
                }).then(() => {
                    console.log('✅ All effects stopped');
                }).catch(err => console.error('Error:', err));
            }

            // Audio player dengan synchronized effects
            const audioPlayer = document.getElementById('audioPlayer');
            
            // Keyframes dari database
            const keyframes = <?php echo json_encode($keyframes->map(function($k) {
                return [
                    'timestamp' => $k->timestamp, 'type' => $k->type, 'data' => $k->data
                ];
            })->values()) ?>;

            console.log(`✅ Loaded ${keyframes.length} keyframes for synchronized playback:`);
            keyframes.forEach((kf, idx) => {
                const timeFormatted = `${Math.floor(kf.timestamp/1000/60)}:${String(Math.floor((kf.timestamp/1000)%60)).padStart(2,'0')}`;
                if (kf.type === 'effect') {
                    console.log(`  ${idx+1}. [${timeFormatted}] Effect: ${kf.data.effect_name} (ID ${kf.data.effect_id})`);
                } else {
                    console.log(`  ${idx+1}. [${timeFormatted}] ${kf.type.toUpperCase()}`);
                }
            });

            // Track mana keyframe yang sudah di-execute
            let executedKeyframes = new Set();

            // Reset saat audio di-restart
            audioPlayer.addEventListener('play', function() {
                executedKeyframes.clear();
                console.log('Audio started - stopping all effects first');
                
                // Stop all effects before starting
                fetch(`http://${SHOW_ESP32_IP}/api/effect/stop`, {
                    method: 'POST',
                    mode: 'no-cors'
                }).then(() => {
                    console.log('All effects stopped - ready to play');
                }).catch(err => console.error('Stop all error:', err));
            });

            audioPlayer.addEventListener('seeked', function() {
                executedKeyframes.clear();
                console.log('Audio seeked - keyframe tracking reset');
            });

            // Monitor audio time dan trigger effects
            audioPlayer.addEventListener('timeupdate', function() {
                const currentTimeMs = Math.floor(audioPlayer.currentTime * 1000); // Convert to milliseconds
                const currentTimeSec = Math.floor(audioPlayer.currentTime);

                keyframes.forEach((keyframe, index) => {
                    // Jika belum di-execute dan waktunya sudah sampai (dengan tolerance 100ms)
                    if (!executedKeyframes.has(index) && currentTimeMs >= keyframe.timestamp - 100) {
                        executedKeyframes.add(index);
                        console.log(`⏰ Time: ${currentTimeSec}s - Triggering keyframe #${index+1}`);
                        executeKeyframe(keyframe);
                    }
                });
            });

            function executeKeyframe(keyframe) {
                const timestamp = keyframe.timestamp;
                const timeFormatted = `${Math.floor(timestamp/1000/60)}:${String(Math.floor((timestamp/1000)%60)).padStart(2,'0')}`;
                
                console.log(`[${timeFormatted}] Executing keyframe at ${timestamp}ms:`, keyframe);

                if (keyframe.type === 'effect') {
                    const effectId = keyframe.data.effect_id;
                    const speed = keyframe.data.speed || 50;
                    const brightness = keyframe.data.brightness || 100;
                    const effectName = keyframe.data.effect_name || 'Unknown';

                    // CHECK IF THIS IS A CUSTOM RGB EFFECT
                    if (keyframe.data.is_custom && keyframe.data.rgb_r !== undefined) {
                        // Get decoder and channel from keyframe (if specified)
                        const decoderId = keyframe.decoder_id || 1;
                        const channelId = keyframe.channel_id || 1;
                        
                        // Apply brightness to RGB values (0-100% brightness)
                        const brightnessMultiplier = brightness / 100;
                        const targetR = Math.round(keyframe.data.rgb_r * brightnessMultiplier);
                        const targetG = Math.round(keyframe.data.rgb_g * brightnessMultiplier);
                        const targetB = Math.round(keyframe.data.rgb_b * brightnessMultiplier);
                        
                        // Calculate fade duration from speed (100% = instant, 1% = 4 seconds)
                        const fadeDuration = Math.round((100 - speed) * 40); // 0-4000ms
                        
                        console.log(`→ CUSTOM RGB Effect "${effectName}" - Decoder ${decoderId}, Channel ${channelId}`);
                        console.log(`  RGB(${targetR}, ${targetG}, ${targetB}) [Brightness: ${brightness}%, Fade: ${fadeDuration}ms]`);
                        console.log(`  Original RGB: (${keyframe.data.rgb_r}, ${keyframe.data.rgb_g}, ${keyframe.data.rgb_b})`);

                        // Stop current effect first
                        fetch(`http://${SHOW_ESP32_IP}/api/effect/stop`, {
                            method: 'POST',
                            mode: 'no-cors'
                        }).then(() => {
                            console.log('  ✓ Stopped previous effect');
                            
                            if (fadeDuration > 100) {
                                // SMOOTH FADE - to specific channel only
                                fadeToRGBShowDetailChannel(targetR, targetG, targetB, fadeDuration, channelId);
                            } else {
                                // INSTANT CHANGE - to specific channel only
                                fetch(`http://${SHOW_ESP32_IP}/api/channel/color`, {
                                    method: 'POST',
                                    headers: { 'Content-Type': 'application/json' },
                                    body: JSON.stringify({ channel: channelId, r: targetR, g: targetG, b: targetB }),
                                    mode: 'no-cors'
                                }).then(() => {
                                    console.log(`  ✅ Decoder ${decoderId} Channel ${channelId} → RGB(${targetR},${targetG},${targetB}) INSTANT`);
                                }).catch(err => console.error(`  ❌ Channel ${channelId} error:`, err));
                            }
                        }).catch(err => console.error('  ❌ Stop effect error:', err));
                        
                    } else {
                        // STANDARD BUILT-IN EFFECT (1-9)
                        console.log(`→ Built-in Effect ID ${effectId} (${effectName}) - Speed: ${speed}%, Brightness: ${brightness}%`);

                        // IMPORTANT: Stop current effect first
                        fetch(`http://${SHOW_ESP32_IP}/api/effect/stop`, {
                            method: 'POST',
                            mode: 'no-cors'
                        }).then(() => {
                            console.log('  ✓ Stopped previous effect');

                            // Set speed
                            return fetch(`http://${SHOW_ESP32_IP}/api/effect/speed`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ speed: speed }),
                                mode: 'no-cors'
                            });
                        }).then(() => {
                            console.log(`  ✓ Speed set to ${speed}%`);

                            // Set brightness
                            return fetch(`http://${SHOW_ESP32_IP}/api/effect/brightness`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ brightness: brightness }),
                                mode: 'no-cors'
                            });
                        }).then(() => {
                            console.log(`  ✓ Brightness set to ${brightness}%`);

                            // Start effect with delay
                            return new Promise(resolve => setTimeout(resolve, 100));
                        }).then(() => {
                            return fetch(`http://${SHOW_ESP32_IP}/api/effect/start`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ effect: effectId }),
                                mode: 'no-cors'
                            });
                        }).then(() => {
                            console.log(`  ✅ Effect ${effectId} (${effectName}) started successfully!`);
                        }).catch(err => console.error(`  ❌ Error executing effect ${effectId}:`, err));
                    }

                } else if (keyframe.type === 'led') {
                    const red = keyframe.data.red || 0;
                    const green = keyframe.data.green || 0;
                    const blue = keyframe.data.blue || 0;

                    console.log(`→ LED RGB(${red}, ${green}, ${blue})`);

                    // Stop effect first
                    fetch(`http://${SHOW_ESP32_IP}/api/effect/stop`, {
                        method: 'POST',
                        mode: 'no-cors'
                    }).catch(err => console.error('Stop effect error:', err));

                    // Set color on all channels
                    for (let channel = 1; channel <= 4; channel++) {
                        fetch(`http://${SHOW_ESP32_IP}/api/channel/color`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ channel: channel, r: red, g: green, b: blue }),
                            mode: 'no-cors'
                        }).catch(err => console.error(`Channel ${channel} color error:`, err));
                    }

                } else if (keyframe.type === 'pump') {
                    const pumpId = keyframe.data.pump_id || 1;
                    const speed = keyframe.data.speed || 0;

                    console.log(`→ Pump ${pumpId} at ${speed}%`);

                    fetch(`http://${SHOW_ESP32_IP}/api/pump/control`, {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/json' },
                        body: JSON.stringify({ pump_id: pumpId, speed: speed }),
                        mode: 'no-cors'
                    }).catch(err => console.error('Pump error:', err));
                }
            }
            
            // Smooth RGB fade function for show detail
            let currentRGBShowDetail = {r: 0, g: 0, b: 0};
            
            function fadeToRGBShowDetail(targetR, targetG, targetB, duration) {
                const startR = currentRGBShowDetail.r;
                const startG = currentRGBShowDetail.g;
                const startB = currentRGBShowDetail.b;
                
                const steps = Math.max(10, Math.floor(duration / 50)); // Update every 50ms
                const stepDuration = duration / steps;
                
                console.log(`  🎨 Fading from RGB(${startR},${startG},${startB}) to RGB(${targetR},${targetG},${targetB}) over ${duration}ms (${steps} steps)`);
                
                for (let i = 0; i <= steps; i++) {
                    setTimeout(() => {
                        const progress = i / steps;
                        const r = Math.round(startR + (targetR - startR) * progress);
                        const g = Math.round(startG + (targetG - startG) * progress);
                        const b = Math.round(startB + (targetB - startB) * progress);
                        
                        // Update all 4 channels
                        for (let channel = 1; channel <= 4; channel++) {
                            fetch(`http://${SHOW_ESP32_IP}/api/channel/color`, {
                                method: 'POST',
                                headers: { 'Content-Type': 'application/json' },
                                body: JSON.stringify({ channel: channel, r: r, g: g, b: b }),
                                mode: 'no-cors'
                            }).catch(() => {});
                        }
                        
                        // Store current color for next fade
                        currentRGBShowDetail = {r: r, g: g, b: b};
                        
                        if (i === steps) {
                            console.log(`  ✅ Fade complete at RGB(${r},${g},${b})`);
                        }
                    }, i * stepDuration);
                }
            }
            
            // NEW: Fade to RGB for SPECIFIC channel only
            function fadeToRGBShowDetailChannel(targetR, targetG, targetB, duration, channelId) {
                const startR = currentRGBShowDetail.r;
                const startG = currentRGBShowDetail.g;
                const startB = currentRGBShowDetail.b;
                
                const steps = Math.max(10, Math.floor(duration / 50)); // Update every 50ms
                const stepDuration = duration / steps;
                
                console.log(`  🎨 Fading Channel ${channelId} from RGB(${startR},${startG},${startB}) to RGB(${targetR},${targetG},${targetB}) over ${duration}ms`);
                
                for (let i = 0; i <= steps; i++) {
                    setTimeout(() => {
                        const progress = i / steps;
                        const r = Math.round(startR + (targetR - startR) * progress);
                        const g = Math.round(startG + (targetG - startG) * progress);
                        const b = Math.round(startB + (targetB - startB) * progress);
                        
                        // Update ONLY the specified channel
                        fetch(`http://${SHOW_ESP32_IP}/api/channel/color`, {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json' },
                            body: JSON.stringify({ channel: channelId, r: r, g: g, b: b }),
                            mode: 'no-cors'
                        }).catch(() => {});
                        
                        // Store current color for next fade
                        currentRGBShowDetail = {r: r, g: g, b: b};
                        
                        if (i === steps) {
                            console.log(`  ✅ Fade complete - Channel ${channelId} at RGB(${r},${g},${b})`);
                        }
                    }, i * stepDuration);
                }
            }

            console.log(`✅ Audio sync system ready!`);
            console.log(`🎵 Klik PLAY pada audio player untuk trigger effects otomatis`);
        </script>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Edit Keyframe Modal -->
        <div x-show="showEditModal" 
             x-cloak
             @keydown.escape.window="showEditModal = false"
             class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             @click.self="showEditModal = false">
            <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md mx-4">
                <h4 class="text-xl font-bold text-gray-900 mb-4">✏️ Edit Effect</h4>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Effect Name</label>
                        <input type="text" 
                               :value="editKeyframe.data?.effect_name"
                               disabled
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg bg-gray-100 text-gray-700 font-semibold">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Waktu: <span class="font-mono text-blue-600" x-text="editKeyframe.timestamp ? Math.floor(editKeyframe.timestamp/1000/60) + ':' + String(Math.floor((editKeyframe.timestamp/1000)%60)).padStart(2,'0') : '0:00'"></span>
                        </label>
                        <input type="text" 
                               x-model="editKeyframe.timeString"
                               placeholder="1:30"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        <p class="text-xs text-gray-500 mt-1">Format: menit:detik (contoh: 1:30)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Speed: <span class="font-bold text-blue-600" x-text="(editKeyframe.data?.speed || 50) + '%'"></span>
                        </label>
                        <input type="range" 
                               x-model="editKeyframe.data.speed"
                               min="1" 
                               max="100" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Brightness: <span class="font-bold text-blue-600" x-text="(editKeyframe.data?.brightness || 100) + '%'"></span>
                        </label>
                        <input type="range" 
                               x-model="editKeyframe.data.brightness"
                               min="0" 
                               max="100" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>
                </div>

                <div class="flex space-x-3 mt-6">
                    <button @click="showEditModal = false" 
                            class="flex-1 px-4 py-2.5 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-medium transition cursor-pointer">
                        Batal
                    </button>
                    <button @click="
                        let timestamp = editKeyframe.timestamp;
                        if (editKeyframe.timeString) {
                            const parts = editKeyframe.timeString.split(':');
                            const minutes = parseInt(parts[0]) || 0;
                            const seconds = parseInt(parts[1]) || 0;
                            timestamp = (minutes * 60 + seconds) * 1000;
                        }
                        $wire.updateKeyframe(editKeyframe.id, timestamp, editKeyframe.data.speed, editKeyframe.data.brightness);
                        showEditModal = false;
                    " 
                            class="flex-1 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition cursor-pointer">
                        💾 Simpan
                    </button>
                </div>
            </div>
        </div>

        <!-- Add Effect Modal -->
        <div x-show="showAddModal" 
             x-cloak
             @keydown.escape.window="showAddModal = false"
             class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50"
             @click.self="showAddModal = false">
            <div class="bg-white rounded-2xl shadow-2xl p-6 w-full max-w-md mx-4">
                <h4 class="text-xl font-bold text-gray-900 mb-4">➕ Tambah Effect Baru</h4>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Effect</label>
                        <select x-model="newEffectId" @change="newEffectName = $el.options[$el.selectedIndex].text" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600 cursor-pointer">
                            <option value="1">🌈 Rainbow</option>
                            <option value="2">⚡ Strobe</option>
                            <option value="3">🌊 Fade</option>
                            <option value="4">🏃 Chase</option>
                            <option value="5">💡 Blink</option>
                            <option value="6">🌀 Wave</option>
                            <option value="7">🔥 Fire</option>
                            <option value="8">🌊 Ocean</option>
                            <option value="9">🚨 Police</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Waktu (format: menit:detik)</label>
                        <input type="text" 
                               x-model="newTime"
                               placeholder="1:30"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-600 focus:border-blue-600">
                        <p class="text-xs text-gray-500 mt-1">Kapan effect ini dimulai (contoh: 1:30)</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Speed: <span class="font-bold text-blue-600" x-text="newSpeed + '%'"></span>
                        </label>
                        <input type="range" 
                               x-model="newSpeed"
                               min="1" 
                               max="100" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Brightness: <span class="font-bold text-blue-600" x-text="newBrightness + '%'"></span>
                        </label>
                        <input type="range" 
                               x-model="newBrightness"
                               min="0" 
                               max="100" 
                               class="w-full h-2 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    </div>
                </div>

                <div class="flex space-x-3 mt-6">
                    <button @click="showAddModal = false" 
                            class="flex-1 px-4 py-2.5 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-medium transition cursor-pointer">
                        Batal
                    </button>
                    <button @click="
                        if (newTime) {
                            const parts = newTime.split(':');
                            const minutes = parseInt(parts[0]) || 0;
                            const seconds = parseInt(parts[1]) || 0;
                            const timestamp = (minutes * 60 + seconds) * 1000;
                            $wire.addNewKeyframe(parseInt(newEffectId), newEffectName, timestamp, parseInt(newSpeed), parseInt(newBrightness));
                            showAddModal = false;
                            newTime = '';
                            newSpeed = 50;
                            newBrightness = 100;
                        }
                    " 
                            class="flex-1 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-medium transition cursor-pointer">
                        ➕ Tambahkan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Keyframes Timeline -->
    <div class="bg-white rounded-lg shadow-sm p-6 border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold text-gray-900">Keyframes Timeline (<?php echo e($keyframes->count()); ?>)</h3>
            <button @click="showAddModal = true" class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition cursor-pointer flex items-center space-x-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
                <span>Tambah Effect</span>
            </button>
        </div>
        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keyframes->count() > 0): ?>
        <div class="space-y-3 max-h-[600px] overflow-y-auto">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $keyframes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $keyframe): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="flex items-start space-x-4 p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition border border-gray-200">
                <!-- Timeline Indicator -->
                <div class="flex flex-col items-center">
                    <div class="w-10 h-10 bg-gray-900 text-white rounded-full flex items-center justify-center font-bold text-sm">
                        <?php echo e($index + 1); ?>

                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($index < $keyframes->count() - 1): ?>
                    <div class="w-0.5 h-8 bg-gray-300 my-1"></div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Keyframe Content -->
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="bg-blue-600 text-white px-3 py-1 rounded-lg font-mono text-sm font-medium">
                            <?php echo e($keyframe->timestamp); ?>ms
                        </div>
                        <div class="px-3 py-1 
                            <?php if($keyframe->type === 'led'): ?> 
                                bg-purple-100 text-purple-700 border border-purple-300
                            <?php elseif($keyframe->type === 'effect'): ?>
                                bg-gradient-to-r from-purple-100 to-pink-100 text-purple-700 border border-purple-300
                            <?php else: ?>
                                bg-cyan-100 text-cyan-700 border border-cyan-300
                            <?php endif; ?>
                            rounded-lg font-semibold text-sm">
                            <?php echo e(strtoupper($keyframe->type)); ?>

                        </div>
                        <div class="text-sm text-gray-500">
                            at <?php echo e(gmdate('i:s', floor($keyframe->timestamp / 1000))); ?>

                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($keyframe->type === 'effect'): ?>
                    <div class="flex items-center space-x-4 flex-1">
                        <div class="w-20 h-20 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg border-2 border-purple-300 flex items-center justify-center">
                            <span class="text-3xl">🎨</span>
                        </div>
                        <div class="flex-1">
                            <p class="text-lg font-bold text-gray-900"><?php echo e($keyframe->data['effect_name'] ?? 'Effect ' . ($keyframe->data['effect_id'] ?? '?')); ?></p>
                            <div class="flex space-x-3 mt-2">
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-600">Speed:</span>
                                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden w-20">
                                        <div class="h-full bg-purple-600 rounded-full" style="width: <?php echo e($keyframe->data['speed'] ?? 50); ?>%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-purple-600"><?php echo e($keyframe->data['speed'] ?? 50); ?>%</span>
                                </div>
                                <div class="flex items-center space-x-2">
                                    <span class="text-xs text-gray-600">Brightness:</span>
                                    <div class="flex-1 h-2 bg-gray-200 rounded-full overflow-hidden w-20">
                                        <div class="h-full bg-yellow-500 rounded-full" style="width: <?php echo e($keyframe->data['brightness'] ?? 100); ?>%"></div>
                                    </div>
                                    <span class="text-sm font-bold text-yellow-600"><?php echo e($keyframe->data['brightness'] ?? 100); ?>%</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex space-x-2">
                            <button type="button"
                                    @click="editKeyframe = <?php echo e(json_encode($keyframe)); ?>; editIndex = <?php echo e($index); ?>; showEditModal = true"
                                    class="px-3 py-2 bg-orange-500 hover:bg-orange-600 text-white rounded-lg font-semibold text-sm transition cursor-pointer active:scale-95">
                                ✏️ Edit
                            </button>
                            <button type="button"
                                    wire:click="deleteKeyframe(<?php echo e($keyframe->id); ?>)"
                                    wire:confirm="Hapus keyframe ini?"
                                    wire:loading.attr="disabled"
                                    wire:loading.class="opacity-50"
                                    class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold text-sm transition cursor-pointer active:scale-95">
                                <span wire:loading.remove wire:target="deleteKeyframe(<?php echo e($keyframe->id); ?>)">🗑️ Hapus</span>
                                <span wire:loading wire:target="deleteKeyframe(<?php echo e($keyframe->id); ?>)">...</span>
                            </button>
                        </div>
                    </div>
                    <?php elseif($keyframe->type === 'led'): ?>
                    <div class="flex items-center space-x-4 flex-1">
                        <?php
                            $data = is_string($keyframe->data) ? json_decode($keyframe->data, true) : $keyframe->data;
                            $red = $data['red'] ?? 0;
                            $green = $data['green'] ?? 0;
                            $blue = $data['blue'] ?? 0;
                        ?>
                        <div class="w-20 h-20 rounded-lg border-2 border-gray-300 shadow-inner" style="background-color: rgb(<?php echo e($red); ?>, <?php echo e($green); ?>, <?php echo e($blue); ?>);"></div>
                        <div class="flex-1">
                            <p class="text-sm font-mono text-gray-700 font-medium">RGB(<?php echo e($red); ?>, <?php echo e($green); ?>, <?php echo e($blue); ?>)</p>
                            <div class="flex space-x-2 mt-2">
                                <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs font-medium">R: <?php echo e($red); ?></span>
                                <span class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-medium">G: <?php echo e($green); ?></span>
                                <span class="px-2 py-1 bg-blue-100 text-blue-700 rounded text-xs font-medium">B: <?php echo e($blue); ?></span>
                            </div>
                        </div>
                        <button type="button"
                                wire:click="deleteKeyframe(<?php echo e($keyframe->id); ?>)"
                                wire:confirm="Hapus keyframe ini?"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-50"
                                class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold text-sm transition cursor-pointer active:scale-95">
                            <span wire:loading.remove wire:target="deleteKeyframe(<?php echo e($keyframe->id); ?>)">🗑️ Hapus</span>
                            <span wire:loading wire:target="deleteKeyframe(<?php echo e($keyframe->id); ?>)">...</span>
                        </button>
                    </div>
                    <?php else: ?>
                    <div class="flex items-center space-x-4 flex-1">
                        <div class="w-20 h-20 bg-cyan-100 rounded-lg border-2 border-cyan-300 flex items-center justify-center">
                            <svg class="w-10 h-10 text-cyan-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <p class="text-sm text-gray-700 font-medium">Pump <?php echo e($keyframe->data['pump_id'] ?? 'N/A'); ?></p>
                            <div class="flex items-center space-x-2 mt-2">
                                <div class="flex-1 h-3 bg-gray-200 rounded-full overflow-hidden w-32">
                                    <div class="h-full bg-cyan-600 rounded-full" style="width: <?php echo e($keyframe->data['speed'] ?? 0); ?>%"></div>
                                </div>
                                <span class="text-lg font-bold text-cyan-600"><?php echo e($keyframe->data['speed'] ?? 0); ?>%</span>
                            </div>
                        </div>
                        <button type="button"
                                wire:click="deleteKeyframe(<?php echo e($keyframe->id); ?>)"
                                wire:confirm="Hapus keyframe ini?"
                                wire:loading.attr="disabled"
                                wire:loading.class="opacity-50"
                                class="px-3 py-2 bg-red-500 hover:bg-red-600 text-white rounded-lg font-semibold text-sm transition cursor-pointer active:scale-95">
                            <span wire:loading.remove wire:target="deleteKeyframe(<?php echo e($keyframe->id); ?>)">🗑️ Hapus</span>
                            <span wire:loading wire:target="deleteKeyframe(<?php echo e($keyframe->id); ?>)">...</span>
                        </button>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
        <?php else: ?>
        <div class="text-center py-12 border-2 border-dashed border-gray-300 rounded-lg">
            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            <p class="text-gray-500 font-medium">No keyframes in this show</p>
        </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</div><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\show-detail.blade.php ENDPATH**/ ?>