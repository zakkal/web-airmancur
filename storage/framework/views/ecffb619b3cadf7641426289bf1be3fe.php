<?php

use Livewire\Component;
use App\Services\Esp32Service;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

?>

<div class="space-y-6">
    <h2 class="text-3xl font-bold text-gray-800">Settings</h2>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('message')): ?>
    <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded">
        <?php echo e(session('message')); ?>

    </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">ESP32 Configuration</h3>
        
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">ESP32 IP Address</label>
                <input 
                    type="text" 
                    wire:model="esp32Ip" 
                    placeholder="192.168.1.100"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-600 focus:border-transparent">
            </div>

            <div class="flex space-x-4">
                <button 
                    wire:click="testConnection" 
                    class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg font-semibold transition">
                    Test Connection
                </button>

                <button 
                    wire:click="saveSettings" 
                    class="px-6 py-2 bg-green-600 hover:bg-green-700 text-white rounded-lg font-semibold transition">
                    Save Settings
                </button>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($testConnectionResult): ?>
            <div class="p-4 rounded-lg <?php echo e($testConnectionResult === 'success' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'); ?>">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($testConnectionResult === 'success'): ?>
                    ✓ Connection successful! ESP32 is responding.
                <?php else: ?>
                    ✗ Connection failed. Please check the IP address and ensure ESP32 is powered on.
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">System Preferences</h3>
        
        <div class="space-y-4">
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h4 class="font-semibold text-gray-800">Auto-refresh Dashboard</h4>
                    <p class="text-sm text-gray-600">Automatically update dashboard every 2 seconds</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" checked class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                </label>
            </div>

            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                <div>
                    <h4 class="font-semibold text-gray-800">Dark Mode</h4>
                    <p class="text-sm text-gray-600">Use dark theme for the interface</p>
                </div>
                <label class="relative inline-flex items-center cursor-pointer">
                    <input type="checkbox" class="sr-only peer">
                    <div class="w-11 h-6 bg-gray-200 peer-focus:ring-4 peer-focus:ring-purple-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-purple-600"></div>
                </label>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">Backup & Restore</h3>
        
        <div class="space-y-4">
            <button 
                wire:click="backupDatabase" 
                class="w-full px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-semibold transition">
                📦 Backup Database
            </button>

            <div class="p-4 bg-yellow-50 border-l-4 border-yellow-500 text-yellow-700 rounded">
                <p class="font-semibold">⚠️ Warning</p>
                <p class="text-sm">Backups are stored in storage/backups/ directory. Download them regularly for safety.</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-lg p-6">
        <h3 class="text-xl font-semibold mb-4 text-gray-800">Maintenance</h3>
        
        <div class="space-y-4">
            <button 
                wire:click="clearLogs" 
                wire:confirm="Are you sure you want to clear all activity logs?"
                class="w-full px-6 py-3 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                🗑️ Clear Activity Logs
            </button>

            <div class="grid grid-cols-2 gap-4 text-center">
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-3xl font-bold text-purple-600"><?php echo e(\App\Models\Show::count()); ?></p>
                    <p class="text-sm text-gray-600">Total Shows</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-3xl font-bold text-purple-600"><?php echo e(\App\Models\ActivityLog::count()); ?></p>
                    <p class="text-sm text-gray-600">Activity Logs</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-3xl font-bold text-purple-600"><?php echo e(\App\Models\ShowKeyframe::count()); ?></p>
                    <p class="text-sm text-gray-600">Keyframes</p>
                </div>
                <div class="p-4 bg-gray-50 rounded-lg">
                    <p class="text-3xl font-bold text-purple-600"><?php echo e(\App\Models\PowerLog::count()); ?></p>
                    <p class="text-sm text-gray-600">Power Logs</p>
                </div>
            </div>
        </div>
    </div>
</div><?php /**PATH C:\projectwater\projectwater mqtt\resources\views\livewire\settings.blade.php ENDPATH**/ ?>