<?php

use Livewire\Component;
use App\Models\ActivityLog;
use App\Models\PowerLog;
use App\Models\LedState;
use Illuminate\Support\Facades\DB;

new class extends Component
{
    public $activityLogs;
    public $powerLogs;
    public $colorUsageStats;
    public $dailyUsage;

    public function mount()
    {
        $this->loadAnalytics();
    }

    public function loadAnalytics()
    {
        $this->activityLogs = ActivityLog::orderBy('created_at', 'desc')->take(50)->get();
        $this->powerLogs = PowerLog::orderBy('created_at', 'desc')->take(100)->get();
        
        $this->colorUsageStats = ActivityLog::where('action', 'LED Control')
            ->select('description', DB::raw('count(*) as count'))
            ->groupBy('description')
            ->orderBy('count', 'desc')
            ->take(10)
            ->get();

        $this->dailyUsage = ActivityLog::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as count')
            )
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->take(30)
            ->get();
    }
};
?>

<div class="space-y-6">
    <h2 class="text-3xl font-bold text-gray-800">Analytics & Logs</h2>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Daily Usage</h3>
            <canvas id="dailyUsageChart" width="400" height="250"></canvas>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Power Efficiency</h3>
            <canvas id="powerEfficiencyChart" width="400" height="250"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Color Usage Statistics</h3>
            <div class="space-y-3 max-h-96 overflow-y-auto">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $colorUsageStats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                    <span class="text-sm text-gray-700"><?php echo e(Str::limit($stat->description, 50)); ?></span>
                    <span class="px-3 py-1 bg-purple-100 text-purple-700 rounded-full text-sm font-bold"><?php echo e($stat->count); ?></span>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="text-center text-gray-400 py-8">No color usage data</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-semibold mb-4 text-gray-800">Activity Logs</h3>
            <div class="space-y-2 max-h-96 overflow-y-auto">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $activityLogs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div class="p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition">
                    <div class="flex justify-between items-start mb-1">
                        <span class="font-semibold text-gray-800"><?php echo e($log->action); ?></span>
                        <span class="text-xs text-gray-500"><?php echo e($log->created_at->format('d/m/Y H:i')); ?></span>
                    </div>
                    <p class="text-sm text-gray-600"><?php echo e($log->description); ?></p>
                    <p class="text-xs text-gray-400 mt-1">IP: <?php echo e($log->ip_address); ?></p>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="text-center text-gray-400 py-8">No activity logs</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">Power Consumption History</h3>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="border-b-2 border-gray-200">
                        <th class="text-left py-3 px-4 text-gray-700">Time</th>
                        <th class="text-left py-3 px-4 text-gray-700">Voltage (V)</th>
                        <th class="text-left py-3 px-4 text-gray-700">Current (A)</th>
                        <th class="text-left py-3 px-4 text-gray-700">Power (W)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $powerLogs->take(20); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4"><?php echo e($log->created_at->format('d/m/Y H:i:s')); ?></td>
                        <td class="py-3 px-4"><?php echo e(number_format($log->voltage, 2)); ?></td>
                        <td class="py-3 px-4"><?php echo e(number_format($log->current, 3)); ?></td>
                        <td class="py-3 px-4 font-semibold text-purple-600"><?php echo e(number_format($log->power_watts, 2)); ?></td>
                    </tr>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-400">No power logs</td>
                    </tr>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

    <?php
        $__scriptKey = '1310609529-0';
        ob_start();
    ?>
<script>
    const dailyCtx = document.getElementById('dailyUsageChart');
    if (dailyCtx) {
        new Chart(dailyCtx, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($dailyUsage->pluck('date')->reverse(), 15, 512) ?>,
                datasets: [{
                    label: 'Daily Activities',
                    data: <?php echo json_encode($dailyUsage->pluck('count')->reverse(), 15, 512) ?>,
                    backgroundColor: 'rgba(102, 126, 234, 0.6)',
                    borderColor: 'rgb(102, 126, 234)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }

    const powerCtx = document.getElementById('powerEfficiencyChart');
    if (powerCtx) {
        new Chart(powerCtx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($powerLogs->take(20)->pluck('created_at')->map(fn($d) => $d->format('H:i'))->reverse(), 15, 512) ?>,
                datasets: [{
                    label: 'Power (W)',
                    data: <?php echo json_encode($powerLogs->take(20)->pluck('power_watts')->reverse(), 15, 512) ?>,
                    borderColor: 'rgb(239, 68, 68)',
                    backgroundColor: 'rgba(239, 68, 68, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false
            }
        });
    }
</script>
    <?php
        $__output = ob_get_clean();

        \Livewire\store($this)->push('scripts', $__output, $__scriptKey)
    ?>
<?php /**PATH C:\projectwater\projectwater mqtt\resources\views\components\⚡analytics.blade.php ENDPATH**/ ?>