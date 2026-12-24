<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\LedState;
use App\Models\PumpState;
use App\Models\PowerLog;
use App\Services\Esp32Service;

new class extends Component
{
    public $ledState;
    public $pumpStates;
    public $powerLogs;
    public $esp32Status;
    public $isConnected = false;

    public function mount()
    {
        $this->loadData();
    }

    public function loadData()
    {
        $this->ledState = LedState::first() ?? LedState::create([
            'red' => 0,
            'green' => 0,
            'blue' => 0,
            'brightness' => 100,
            'is_on' => false,
        ]);

        $this->pumpStates = PumpState::all();
        if ($this->pumpStates->isEmpty()) {
            for ($i = 1; $i <= 3; $i++) {
                PumpState::create(['pump_number' => $i, 'speed' => 0, 'is_on' => false]);
            }
            $this->pumpStates = PumpState::all();
        }

        $this->powerLogs = PowerLog::orderBy('created_at', 'desc')->take(20)->get();

        $esp32Service = app(Esp32Service::class);
        $this->esp32Status = $esp32Service->getStatus();
        $this->isConnected = $this->esp32Status !== null;
    }

    public function refreshStatus()
    {
        $this->loadData();
    }
};
?>

<div class="space-y-8">
    <!-- Header -->
    <div>
        <h2 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-cyan-600 bg-clip-text text-transparent mb-2">
            Dashboard
        </h2>
        <p class="text-gray-600">Real-time monitoring and system status</p>
    </div>

    <div wire:poll.2s="refreshStatus">
        <!-- Status Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">
            <!-- Connection Status -->
            <div class="bg-white rounded-2xl p-6 border <?php echo e($isConnected ? 'border-green-200 shadow-green-100/50' : 'border-red-200 shadow-red-100/50'); ?> shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br <?php echo e($isConnected ? 'from-green-500 to-emerald-500' : 'from-red-500 to-pink-500'); ?> rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path>
                        </svg>
                    </div>
                    <div class="w-3 h-3 <?php echo e($isConnected ? 'bg-green-400' : 'bg-red-400'); ?> rounded-full animate-pulse"></div>
                </div>
                <h3 class="text-sm text-gray-500 mb-1">ESP32 Status</h3>
                <p class="text-2xl font-bold <?php echo e($isConnected ? 'text-green-600' : 'text-red-600'); ?>">
                    <?php echo e($isConnected ? 'Connected' : 'Disconnected'); ?>

                </p>
            </div>

            <!-- LED Status -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 rounded-xl flex items-center justify-center shadow-lg border-2 border-gray-100" style="background-color: rgb(<?php echo e($ledState->red); ?>, <?php echo e($ledState->green); ?>, <?php echo e($ledState->blue); ?>);">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                        </svg>
                    </div>
                    <span class="px-3 py-1 <?php echo e($ledState->is_on ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600'); ?> rounded-full text-xs font-bold">
                        <?php echo e($ledState->is_on ? 'ON' : 'OFF'); ?>

                    </span>
                </div>
                <h3 class="text-sm text-gray-500 mb-1">LED Status</h3>
                <p class="text-lg font-bold text-gray-800">RGB(<?php echo e($ledState->red); ?>, <?php echo e($ledState->green); ?>, <?php echo e($ledState->blue); ?>)</p>
            </div>

            <!-- Brightness -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-yellow-500 to-orange-500 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm text-gray-500 mb-1">Brightness</h3>
                <p class="text-3xl font-bold text-gray-800"><?php echo e($ledState->brightness); ?><span class="text-xl text-gray-500">%</span></p>
            </div>

            <!-- Active Pumps -->
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between mb-4">
                    <div class="w-14 h-14 bg-gradient-to-br from-cyan-500 to-blue-500 rounded-xl flex items-center justify-center shadow-lg">
                        <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>
                <h3 class="text-sm text-gray-500 mb-1">Active Pumps</h3>
                <p class="text-3xl font-bold text-gray-800"><?php echo e($pumpStates->where('is_on', true)->count()); ?><span class="text-xl text-gray-500">/3</span></p>
            </div>
        </div>

        <!-- Pumps Status -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $pumpStates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pump): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
            <div class="bg-white rounded-2xl p-6 border border-gray-200 shadow-lg hover:shadow-xl transition-all">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Pump <?php echo e($pump->pump_number); ?></h3>
                    <span class="px-3 py-1 <?php echo e($pump->is_on ? 'bg-cyan-100 text-cyan-700 border border-cyan-200' : 'bg-gray-100 text-gray-600'); ?> rounded-full text-xs font-bold">
                        <?php echo e($pump->is_on ? 'ACTIVE' : 'IDLE'); ?>

                    </span>
                </div>
                <div class="relative w-full h-3 bg-gray-100 rounded-full overflow-hidden mb-3">
                    <div class="absolute inset-y-0 left-0 bg-gradient-to-r from-cyan-500 to-blue-500 rounded-full transition-all" style="width: <?php echo e($pump->speed); ?>%"></div>
                </div>
                <p class="text-2xl font-bold text-cyan-600"><?php echo e($pump->speed); ?><span class="text-sm text-gray-500">% Speed</span></p>
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-2xl p-8 border border-gray-200 shadow-lg">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-500 to-pink-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                    <span>Power Consumption</span>
                </h3>
                <canvas id="powerChart" height="250"></canvas>
            </div>

            <div class="bg-white rounded-2xl p-8 border border-gray-200 shadow-lg">
                <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center space-x-2">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-lg flex items-center justify-center">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span>Recent Activity</span>
                </h3>
                <div class="space-y-3 max-h-[300px] overflow-y-auto custom-scrollbar">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $powerLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-all">
                        <div class="flex items-center space-x-3">
                            <div class="w-2 h-2 bg-cyan-500 rounded-full animate-pulse"></div>
                            <span class="text-sm text-gray-600"><?php echo e($log->created_at->format('H:i:s')); ?></span>
                        </div>
                        <span class="text-sm font-bold text-cyan-600"><?php echo e(number_format($log->power_watts, 2)); ?>W</span>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <div class="text-center py-12">
                        <p class="text-gray-400">No activity data</p>
                    </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

    <?php
        $__scriptKey = '1759027472-0';
        ob_start();
    ?>
<script>
    const ctx = document.getElementById('powerChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($powerLogs->pluck('created_at')->map(fn($d) => $d->format('H:i'))->reverse(), 15, 512) ?>,
                datasets: [{
                    label: 'Power (W)',
                    data: <?php echo json_encode($powerLogs->pluck('power_watts')->reverse(), 15, 512) ?>,
                    borderColor: 'rgb(6, 182, 212)',
                    backgroundColor: 'rgba(6, 182, 212, 0.1)',
                    borderWidth: 3,
                    tension: 0.4,
                    fill: true,
                    pointRadius: 4,
                    pointBackgroundColor: 'rgb(6, 182, 212)',
                    pointBorderColor: '#fff',
                    pointBorderWidth: 2,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: '#4b5563',
                            font: { size: 14 }
                        }
                    }
                },
                scales: {
                    y: {
                        ticks: { color: '#6b7280' },
                        grid: { color: '#f3f4f6' }
                    },
                    x: {
                        ticks: { color: '#6b7280' },
                        grid: { color: '#f3f4f6' }
                    }
                }
            }
        });
    }
</script>
    <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?>

<style>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: #f3f4f6;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: #06b6d4;
    border-radius: 10px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: #0891b2;
}
</style>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\⚡dashboard.blade.php ENDPATH**/ ?>