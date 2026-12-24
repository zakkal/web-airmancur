<?php

use Livewire\Component;
use App\Models\LedState;
use App\Models\PumpState;
use App\Models\ColorPreset;
use App\Models\ActivityLog;
use App\Services\Esp32Service;

new class extends Component
{
    public $red = 0;
    public $green = 0;
    public $blue = 0;
    public $brightness = 100;
    public $ledOn = false;

    public $pump1Speed = 0;
    public $pump2Speed = 0;
    public $pump3Speed = 0;
    public $pump1On = false;
    public $pump2On = false;
    public $pump3On = false;

    public $colorPresets;

    public function mount()
    {
        $ledState = LedState::first();
        if ($ledState) {
            $this->red = $ledState->red;
            $this->green = $ledState->green;
            $this->blue = $ledState->blue;
            $this->brightness = $ledState->brightness;
            $this->ledOn = $ledState->is_on;
        }

        $this->colorPresets = ColorPreset::all();
    }

    public function toggleLed()
    {
        $this->ledOn = !$this->ledOn;
        $this->updateLed();
    }

    public function setQuickColor($r, $g, $b)
    {
        $this->red = $r;
        $this->green = $g;
        $this->blue = $b;
        $this->ledOn = true;
        $this->updateLed();
    }

    public function updateLed()
    {
        $esp32Service = app(Esp32Service::class);
        
        if ($this->ledOn) {
            $esp32Service->setColor($this->red, $this->green, $this->blue);
            $esp32Service->setBrightness($this->brightness);
        } else {
            $esp32Service->setColor(0, 0, 0);
        }

        LedState::updateOrCreate(
            ['id' => 1],
            [
                'red' => $this->red,
                'green' => $this->green,
                'blue' => $this->blue,
                'brightness' => $this->brightness,
                'is_on' => $this->ledOn,
            ]
        );

        ActivityLog::create([
            'action' => 'LED Control',
            'description' => "LED set to RGB({$this->red}, {$this->green}, {$this->blue}), Brightness: {$this->brightness}%",
            'ip_address' => request()->ip(),
        ]);
    }

    public function controlPump($pumpNumber, $speed, $isOn)
    {
        $esp32Service = app(Esp32Service::class);
        $esp32Service->controlPump($pumpNumber, $isOn ? $speed : 0);

        PumpState::updateOrCreate(
            ['pump_number' => $pumpNumber],
            ['speed' => $speed, 'is_on' => $isOn]
        );

        ActivityLog::create([
            'action' => 'Pump Control',
            'description' => "Pump {$pumpNumber} set to " . ($isOn ? "{$speed}%" : "OFF"),
            'ip_address' => request()->ip(),
        ]);
    }

    public function updatePump1()
    {
        $this->controlPump(1, $this->pump1Speed, $this->pump1On);
    }

    public function updatePump2()
    {
        $this->controlPump(2, $this->pump2Speed, $this->pump2On);
    }

    public function updatePump3()
    {
        $this->controlPump(3, $this->pump3Speed, $this->pump3On);
    }
};
?>

<div class="space-y-6">
    <!-- Header -->
    <div>
        <h2 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent mb-2">
            Manual Control
        </h2>
        <p class="text-gray-600">Direct control of LED lights and water pumps</p>
    </div>

    <!-- LED Control -->
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-200">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-2xl font-bold text-gray-800 flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-500 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                    </svg>
                </div>
                <span>LED RGB Control</span>
            </h3>
            <button 
                wire:click="toggleLed" 
                class="px-8 py-3 rounded-xl font-bold text-white transition-all shadow-lg <?php echo e($ledOn ? 'bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600' : 'bg-gray-400 hover:bg-gray-500'); ?>">
                <?php echo e($ledOn ? 'LED ON' : 'LED OFF'); ?>

            </button>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Left: Color Preview & Quick Colors -->
            <div>
                <h4 class="text-lg font-semibold text-gray-700 mb-4">Current Color Preview</h4>
                <div class="w-full h-48 rounded-2xl shadow-lg mb-6 border-4 border-white" style="background-color: rgb(<?php echo e($red); ?>, <?php echo e($green); ?>, <?php echo e($blue); ?>); box-shadow: 0 10px 40px rgba(<?php echo e($red); ?>, <?php echo e($green); ?>, <?php echo e($blue); ?>, 0.3);"></div>

                <h4 class="text-lg font-semibold text-gray-700 mb-4">Quick Colors</h4>
                <div class="grid grid-cols-3 gap-3">
                    <button wire:click="setQuickColor(255, 0, 0)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(255, 0, 0);"></button>
                    <button wire:click="setQuickColor(0, 255, 0)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(0, 255, 0);"></button>
                    <button wire:click="setQuickColor(0, 0, 255)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(0, 0, 255);"></button>
                    <button wire:click="setQuickColor(255, 255, 0)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(255, 255, 0);"></button>
                    <button wire:click="setQuickColor(255, 0, 255)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(255, 0, 255);"></button>
                    <button wire:click="setQuickColor(0, 255, 255)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(0, 255, 255);"></button>
                    <button wire:click="setQuickColor(255, 165, 0)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(255, 165, 0);"></button>
                    <button wire:click="setQuickColor(128, 0, 128)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(128, 0, 128);"></button>
                    <button wire:click="setQuickColor(255, 255, 255)" class="h-16 rounded-xl shadow-lg hover:shadow-xl transition-all hover:scale-105" style="background-color: rgb(255, 255, 255);"></button>
                </div>
            </div>

            <!-- Right: RGB Sliders -->
            <div class="space-y-6">
                <div class="bg-gradient-to-r from-red-50 to-red-100 p-6 rounded-2xl">
                    <label class="block text-sm font-bold text-red-700 mb-3 flex items-center justify-between">
                        <span class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-red-500 rounded-full"></div>
                            <span>Red</span>
                        </span>
                        <span class="text-2xl"><?php echo e($red); ?></span>
                    </label>
                    <input type="range" wire:model.live="red" wire:change="updateLed" min="0" max="255" class="w-full h-3 bg-red-200 rounded-lg appearance-none cursor-pointer accent-red-500">
                </div>

                <div class="bg-gradient-to-r from-green-50 to-green-100 p-6 rounded-2xl">
                    <label class="block text-sm font-bold text-green-700 mb-3 flex items-center justify-between">
                        <span class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-green-500 rounded-full"></div>
                            <span>Green</span>
                        </span>
                        <span class="text-2xl"><?php echo e($green); ?></span>
                    </label>
                    <input type="range" wire:model.live="green" wire:change="updateLed" min="0" max="255" class="w-full h-3 bg-green-200 rounded-lg appearance-none cursor-pointer accent-green-500">
                </div>

                <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-6 rounded-2xl">
                    <label class="block text-sm font-bold text-blue-700 mb-3 flex items-center justify-between">
                        <span class="flex items-center space-x-2">
                            <div class="w-4 h-4 bg-blue-500 rounded-full"></div>
                            <span>Blue</span>
                        </span>
                        <span class="text-2xl"><?php echo e($blue); ?></span>
                    </label>
                    <input type="range" wire:model.live="blue" wire:change="updateLed" min="0" max="255" class="w-full h-3 bg-blue-200 rounded-lg appearance-none cursor-pointer accent-blue-500">
                </div>

                <div class="bg-gradient-to-r from-yellow-50 to-orange-100 p-6 rounded-2xl">
                    <label class="block text-sm font-bold text-orange-700 mb-3 flex items-center justify-between">
                        <span class="flex items-center space-x-2">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span>Brightness</span>
                        </span>
                        <span class="text-2xl"><?php echo e($brightness); ?>%</span>
                    </label>
                    <input type="range" wire:model.live="brightness" wire:change="updateLed" min="0" max="100" class="w-full h-3 bg-orange-200 rounded-lg appearance-none cursor-pointer accent-orange-500">
                </div>
            </div>
        </div>
    </div>

    <!-- Pump Control -->
    <div class="bg-white rounded-2xl shadow-lg p-8 border border-gray-200">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center space-x-3">
            <div class="w-12 h-12 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                </svg>
            </div>
            <span>Pump Control</span>
        </h3>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 1; $i <= 3; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="bg-gradient-to-br from-cyan-50 to-blue-50 p-6 rounded-2xl border border-cyan-200">
                <div class="flex items-center justify-between mb-4">
                    <h4 class="text-lg font-bold text-gray-800">Pump <?php echo e($i); ?></h4>
                    <button 
                        wire:click="$toggle('pump<?php echo e($i); ?>On')" 
                        wire:click="updatePump<?php echo e($i); ?>"
                        class="px-6 py-2 rounded-xl font-bold text-white transition-all shadow-md <?php echo e(${'pump' . $i . 'On'} ? 'bg-gradient-to-r from-green-500 to-emerald-500 hover:from-green-600 hover:to-emerald-600' : 'bg-gray-400 hover:bg-gray-500'); ?>">
                        <?php echo e(${'pump' . $i . 'On'} ? 'ON' : 'OFF'); ?>

                    </button>
                </div>
                <div class="mb-4">
                    <div class="relative w-full h-4 bg-gray-200 rounded-full overflow-hidden">
                        <div class="absolute inset-y-0 left-0 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full transition-all" style="width: <?php echo e(${'pump' . $i . 'Speed'}); ?>%"></div>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Speed: <?php echo e(${'pump' . $i . 'Speed'}); ?>%</label>
                    <input type="range" wire:model.live="pump<?php echo e($i); ?>Speed" wire:change="updatePump<?php echo e($i); ?>" min="0" max="100" class="w-full h-3 bg-blue-200 rounded-lg appearance-none cursor-pointer accent-cyan-500">
                </div>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    </div>
</div>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\⚡manual-control.blade.php ENDPATH**/ ?>