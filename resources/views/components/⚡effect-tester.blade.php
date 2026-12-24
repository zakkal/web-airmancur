<div class="p-6 bg-gray-50 min-h-screen">
    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">✨ Effect Tester</h1>
        <p class="text-gray-600 mt-2">Test ESP32 effects live on your decoders & channels</p>
    </div>

    <!-- Flash Message -->
    @if (session()->has('message'))
        <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
            {{ session('message') }}
        </div>
    @endif
    
    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <!-- Main Content -->
    <div class="bg-white rounded-lg shadow-md border border-gray-200 p-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Left: Controls -->
            <div class="space-y-4">
                <h2 class="text-xl font-bold text-gray-900 mb-4">🎮 Controls</h2>

                <!-- Decoder Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Decoder</label>
                    <select wire:model.live="effectDecoderId" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                        <option value="">-- Choose Decoder --</option>
                        @foreach($decoders as $decoder)
                            <option value="{{ $decoder->id }}">Decoder {{ $decoder->id }} - {{ $decoder->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Channel Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Channel</label>
                    <select wire:model="effectChannelId" 
                            class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                            {{ !$effectDecoderId ? 'disabled' : '' }}>
                        <option value="">-- Choose Channel --</option>
                        @if($effectDecoderId)
                            @foreach($this->getChannelsForDecoder() as $channel)
                                <option value="{{ $channel->id }}">
                                    Channel {{ $channel->channel_number }} 
                                    @if($channel->name) - {{ $channel->name }} @endif
                                    ({{ $channel->type === 'pump' ? 'Pump' : 'Lamp' }})
                                </option>
                            @endforeach
                        @endif
                    </select>
                </div>

                <!-- Effect Selection -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Select Effect</label>
                    <div class="grid grid-cols-3 gap-2">
                        @php
                            $effects = [
                                1 => ['name' => 'Rainbow', 'icon' => '🌈', 'color' => 'from-red-500 via-yellow-500 to-blue-500'],
                                2 => ['name' => 'Strobe', 'icon' => '⚡', 'color' => 'from-gray-700 to-gray-900'],
                                3 => ['name' => 'Fade', 'icon' => '🌊', 'color' => 'from-indigo-500 to-purple-600'],
                                4 => ['name' => 'Chase', 'icon' => '🏃', 'color' => 'from-emerald-500 to-green-600'],
                                5 => ['name' => 'Blink', 'icon' => '💡', 'color' => 'from-amber-500 to-orange-600'],
                                6 => ['name' => 'Wave', 'icon' => '🌀', 'color' => 'from-blue-500 to-cyan-600'],
                                7 => ['name' => 'Fire', 'icon' => '🔥', 'color' => 'from-red-600 to-orange-600'],
                                8 => ['name' => 'Ocean', 'icon' => '🌊', 'color' => 'from-cyan-500 to-blue-600'],
                                9 => ['name' => 'Police', 'icon' => '🚨', 'color' => 'from-red-600 via-white to-blue-600'],
                            ];
                        @endphp
                        @foreach($effects as $id => $effect)
                            <button wire:click="$set('effectId', {{ $id }})" 
                                    class="px-3 py-3 rounded-lg text-white text-sm font-medium transition shadow-lg
                                    {{ $effectId == $id ? 'ring-4 ring-blue-400 scale-105 bg-gradient-to-r ' . $effect['color'] : 'bg-gray-400 hover:bg-gray-500' }}">
                                <div class="text-xl mb-1">{{ $effect['icon'] }}</div>
                                <div class="text-xs">{{ $effect['name'] }}</div>
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Speed Control -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Speed: {{ $effectSpeed }}%</label>
                    <input type="range" wire:model.live="effectSpeed" min="1" max="100" 
                           class="w-full h-3 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                        <span>Slow</span>
                        <span>Fast</span>
                    </div>
                </div>

                <!-- Brightness Control -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Brightness: {{ $effectBrightness }}%</label>
                    <input type="range" wire:model.live="effectBrightness" min="0" max="100" 
                           class="w-full h-3 bg-gray-200 rounded-lg appearance-none cursor-pointer accent-blue-600">
                    <div class="flex justify-between text-xs text-gray-500 mt-1">
                        <span>Off</span>
                        <span>Max</span>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex space-x-3 pt-4">
                    <button wire:click="playEffect" 
                            class="flex-1 px-6 py-3 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold shadow-lg transition active:scale-95">
                        ▶️ Play Effect
                    </button>
                    <button wire:click="stopEffect" 
                            class="px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold shadow-lg transition active:scale-95">
                        ⏹️ Stop
                    </button>
                </div>
                
                <!-- Save as Show Button -->
                <div class="pt-2">
                    <button wire:click="openSaveModal" 
                            class="w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold shadow-lg transition active:scale-95 flex items-center justify-center space-x-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path>
                        </svg>
                        <span>💾 Save as Show</span>
                    </button>
                </div>
            </div>

            <!-- Right: Info -->
            <div class="space-y-4">
                <h2 class="text-xl font-bold text-gray-900 mb-4">ℹ️ Information</h2>
                
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-lg p-5 border border-blue-200">
                    <h3 class="font-bold text-gray-900 mb-3">MQTT Broker Connection</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex items-center">
                            <span class="text-blue-600 mr-2">📡</span>
                            <span class="text-gray-700"><strong>Broker:</strong> {{ $mqttBroker }}:1883</span>
                        </div>
                        <div class="flex items-center">
                            <span class="text-green-600 mr-2">✓</span>
                            <span class="text-gray-700"><strong>Protocol:</strong> MQTT (not HTTP)</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-purple-50 to-pink-50 rounded-lg p-5 border border-purple-200">
                    <h3 class="font-bold text-gray-900 mb-3">How It Works</h3>
                    <div class="space-y-2 text-sm text-gray-700">
                        <div class="flex items-start">
                            <span class="text-purple-600 mr-2">1.</span>
                            <span>Select decoder & channel from dropdown</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-purple-600 mr-2">2.</span>
                            <span>Choose one of 9 built-in ESP32 effects</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-purple-600 mr-2">3.</span>
                            <span>Adjust speed & brightness sliders</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-purple-600 mr-2">4.</span>
                            <span>Click "Play Effect" to send to ESP32</span>
                        </div>
                        <div class="flex items-start">
                            <span class="text-purple-600 mr-2">5.</span>
                            <span>Effects run live (not saved to database)</span>
                        </div>
                    </div>
                </div>

                @if($effectDecoderId && $effectChannelId)
                    <div class="bg-gradient-to-br from-green-50 to-emerald-50 rounded-lg p-5 border border-green-300">
                        <h3 class="font-bold text-gray-900 mb-2">✅ Current Selection</h3>
                        <div class="text-sm">
                            <div class="flex items-center mb-1">
                                <span class="font-semibold text-gray-700 mr-2">Decoder:</span>
                                <span class="text-gray-900">{{ $decoders->where('id', $effectDecoderId)->first()?->name }}</span>
                            </div>
                            <div class="flex items-center">
                                <span class="font-semibold text-gray-700 mr-2">Channel:</span>
                                <span class="text-gray-900">
                                    {{ $this->getChannelsForDecoder()->where('id', $effectChannelId)->first()?->channel_number }}
                                    @if($this->getChannelsForDecoder()->where('id', $effectChannelId)->first()?->name)
                                        - {{ $this->getChannelsForDecoder()->where('id', $effectChannelId)->first()?->name }}
                                    @endif
                                </span>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="bg-gradient-to-br from-amber-50 to-yellow-50 rounded-lg p-5 border border-amber-200">
                    <h3 class="font-bold text-gray-900 mb-2">💡 Tips</h3>
                    <ul class="space-y-1 text-sm text-gray-700">
                        <li class="flex items-start">
                            <span class="text-amber-600 mr-2">•</span>
                            <span>Pump channels only support brightness (no RGB effects)</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-amber-600 mr-2">•</span>
                            <span>Lamp channels support full RGB effects</span>
                        </li>
                        <li class="flex items-start">
                            <span class="text-amber-600 mr-2">•</span>
                            <span>Stop effect before switching to another</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Save as Show Modal -->
    @if($showSaveModal)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" wire:click="closeSaveModal">
            <div class="bg-white rounded-lg shadow-2xl p-6 w-full max-w-md" wire:click.stop>
                <h2 class="text-2xl font-bold text-gray-900 mb-4">💾 Save as Show</h2>
                
                <div class="space-y-4">
                    <!-- Show Name -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Show Name *</label>
                        <input type="text" wire:model="showName" 
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="e.g., Rainbow Effect Show">
                        @error('showName') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                    </div>
                    
                    <!-- Show Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                        <textarea wire:model="showDescription" rows="3"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                                  placeholder="Describe your show..."></textarea>
                    </div>
                    
                    <!-- Duration -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Duration (seconds) *</label>
                        <input type="number" wire:model="effectDuration" min="1" max="300"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
                               placeholder="10">
                        @error('effectDuration') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                        <p class="text-xs text-gray-500 mt-1">Effect will run for this duration, then stop automatically</p>
                    </div>
                    
                    <!-- Info -->
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <p class="text-sm text-blue-800">
                            <strong>ℹ️ Note:</strong> This will create a show WITHOUT audio. 
                            Perfect for testing effects and can be scheduled to run automatically.
                        </p>
                    </div>
                </div>
                
                <!-- Actions -->
                <div class="flex space-x-3 mt-6">
                    <button wire:click="closeSaveModal" 
                            class="flex-1 px-4 py-2 bg-gray-300 hover:bg-gray-400 text-gray-800 rounded-lg font-semibold transition">
                        Cancel
                    </button>
                    <button wire:click="saveAsShow" 
                            class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                        💾 Save Show
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>
