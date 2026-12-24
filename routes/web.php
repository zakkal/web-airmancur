<?php

use App\Models\ActivityLog;
use App\Models\Show;
use App\Models\ShowSchedule;
use App\Services\Esp32Service;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.dashboard');
})->name('dashboard'); 

Route::get('/manual-control', function () {
    return view('pages.manual-control');
});

Route::get('/show-manager', function () {
    return view('pages.show-manager');
})->name('show-manager');

Route::get('/show/{id}', function ($id) {
    return view('pages.show-detail', ['id' => $id]);
})->name('show.detail');

// API endpoint untuk get keyframes (untuk audio sync)
Route::get('/api/show/{id}/keyframes', function ($id) {
    try {
        $show = Show::findOrFail($id);

        // Get keyframes - data is already decoded by Eloquent casts
        $keyframes = $show->keyframes()->orderBy('timestamp')->get()->map(function($kf) {
            // If data is string, decode it. If already array, use as-is
            $data = is_string($kf->data) ? json_decode($kf->data, true) : $kf->data;
            
            return [
                'id' => $kf->id,
                'timestamp' => $kf->timestamp,
                'type' => $kf->type,
                'data' => $data,
                'decoder_id' => $kf->decoder_id,
                'channel_id' => $kf->channel_id,
            ];
        });

        return response()->json([
            'show_id' => $show->id,
            'show_name' => $show->name,
            'duration' => $show->duration,
            'keyframes' => $keyframes,
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Debug route
Route::get('/api/test/keyframes', function () {
    $show = Show::find(48);
    return response()->json([
        'show_exists' => $show ? true : false,
        'keyframes_count' => $show ? $show->keyframes()->count() : 0,
        'raw_keyframes' => $show ? $show->keyframes()->get() : []
    ]);
});

// MQTT API endpoints for show playback
Route::post('/api/mqtt/effect/play', function () {
    $esp32Service = app(\App\Services\Esp32Service::class);
    
    $decoder = request('decoder', 1);
    $channel = request('channel', 1);
    $effect = request('effect', 1);
    $speed = request('speed', 50);
    $brightness = request('brightness', 100);
    
    $result = $esp32Service->playEffect($decoder, $channel, $effect, $speed, $brightness);
    
    return response()->json(['success' => $result]);
});

Route::post('/api/mqtt/effect/stop', function () {
    $esp32Service = app(\App\Services\Esp32Service::class);
    
    $decoder = request('decoder');
    $channel = request('channel');
    
    $result = $esp32Service->stopEffect($decoder, $channel);
    
    return response()->json(['success' => $result]);
});

Route::post('/api/mqtt/pump/control', function () {
    $esp32Service = app(\App\Services\Esp32Service::class);
    
    $decoder = request('decoder', 1);
    $channel = request('channel', 1);
    $speed = request('speed', 0);
    
    $result = $esp32Service->controlPump(1, $speed, $decoder, $channel);
    
    return response()->json(['success' => $result]);
});

Route::get('/choreography-editor', function () {
    return view('pages.choreography-editor');
});

Route::get('/timer-editor', function () {
    return view('pages.timer-editor');
})->name('timer-editor');

Route::get('/analytics', function () {
    return view('pages.analytics');
});

// Quick Control API (via MQTT)
Route::post('/api/quick-control/on', function (Esp32Service $esp32) {
    try {
        // Turn ON all decoders (1-7)
        for ($d = 1; $d <= 7; $d++) {
            $esp32->turnOnAll($d);
        }
        
        ActivityLog::create([
            'action' => 'Quick Control',
            'description' => 'All lights turned ON via Quick Control (MQTT)',
            'ip_address' => request()->ip(),
        ]);
        
        return response()->json(['status' => 'ok', 'message' => 'All lights turned ON']);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
});

Route::post('/api/quick-control/off', function (Esp32Service $esp32) {
    try {
        // Turn OFF all decoders (1-7)
        for ($d = 1; $d <= 7; $d++) {
            $esp32->turnOffAll($d);
        }
        
        ActivityLog::create([
            'action' => 'Quick Control',
            'description' => 'All lights turned OFF via Quick Control (MQTT)',
            'ip_address' => request()->ip(),
        ]);
        
        return response()->json(['status' => 'ok', 'message' => 'All lights turned OFF']);
    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
    }
});

Route::get('/settings', function () {
    return view('pages.settings');
});

Route::get('/decoder-management', function () {
    return view('pages.decoder-management');
})->name('decoder.management');

Route::get('/effect-tester', function () {
    return view('pages.effect-tester');
})->name('effect.tester');

Route::get('/show-decoder-config', function () {
    return view('pages.show-decoder-config');
})->name('show.decoder.config');

Route::get('/show-decoder-no-audio', \App\Livewire\ShowTimerEditor::class)->name('show.decoder.no-audio');

Route::get('/show-decoder/{id}', function ($id) {
    return view('pages.show-decoder-editor', ['id' => $id]);
})->name('show.decoder.edit');

Route::get('/settings/channels', function () {
    return view('pages.channel-configuration');
})->name('settings.channels');

// Monas Control - Professional UI for 9 Decoder System  
Route::get('/monas-control', function () {
    return view('pages.monas-control-v2');
})->name('monas.control');

// Quick cancel schedule without Livewire (untuk avoid ESP32 timeout blocking)
Route::post('/api/schedule/{id}/cancel', function ($id) {
    try {
        $schedule = ShowSchedule::findOrFail($id);
        
        if ($schedule->status !== 'pending') {
            return response()->json(['success' => false, 'message' => 'Schedule tidak pending'], 400);
        }
        
        $schedule->update(['status' => 'cancelled']);
        
        ActivityLog::create([
            'action' => 'Cancel Schedule',
            'description' => "Cancelled scheduled show: {$schedule->show->name}",
            'ip_address' => request()->ip(),
        ]);
        
        return response()->json(['success' => true, 'message' => 'Schedule cancelled']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// Mark schedule as playing (called by auto-play JavaScript)
Route::post('/api/schedule/{id}/playing', function ($id) {
    try {
        $schedule = ShowSchedule::findOrFail($id);
        
        // Only update if still pending (prevent duplicate plays)
        if ($schedule->status !== 'pending') {
            \Log::warning("[Auto-Play] Schedule #{$id} already {$schedule->status}, skipping");
            return response()->json(['success' => true, 'message' => 'Already processed', 'status' => $schedule->status]);
        }
        
        $schedule->update(['status' => 'completed']);
        
        ActivityLog::create([
            'action' => 'Auto-Play Schedule',
            'description' => "Auto-played: {$schedule->show->name} at " . $schedule->scheduled_at->format('H:i'),
            'ip_address' => request()->ip(),
        ]);
        
        \Log::info("[Auto-Play] Schedule #{$id} ({$schedule->show->name}) marked as completed");
        
        return response()->json(['success' => true, 'message' => 'Marked as completed']);
    } catch (\Exception $e) {
        \Log::error("[Auto-Play] Failed to mark schedule #{$id} as completed: " . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
});

// ESP32 API Routes
Route::get('/api/esp32/status', function () {
    $esp32Service = app(Esp32Service::class);
    $isOnline = $esp32Service->isOnline();

    return response()->json([
        'online' => $isOnline,
        'ip' => $esp32Service->getIpAddress(),
        'checked_at' => now()->toIso8601String(),
    ]);
});

// Set Color API for Channel Configuration
Route::post('/api/esp32/setColor', function (Illuminate\Http\Request $request) {
    $esp32Service = app(Esp32Service::class);
    
    $r = $request->input('r', 0);
    $g = $request->input('g', 0);
    $b = $request->input('b', 0);
    $channel = $request->input('channel', 1);
    
    $success = $esp32Service->setColor($r, $g, $b, $channel);
    
    return response()->json([
        'success' => $success,
        'r' => $r,
        'g' => $g,
        'b' => $b,
        'channel' => $channel,
    ]);
});

Route::get('/test-scheduler', function () {
    $html = "<h1>Scheduler Debug</h1>";
    $html .= "<p>Current Time: " . now()->format('Y-m-d H:i:s') . "</p>";
    
    $html .= "<h2>All Pending Schedules:</h2>";
    $schedules = \App\Models\ShowSchedule::where('status', 'pending')
        ->orderBy('scheduled_at', 'desc')
        ->with('show')
        ->get();
    
    if ($schedules->isEmpty()) {
        $html .= "<p style='color:red'>No pending schedules found!</p>";
    } else {
        $html .= "<table border='1' cellpadding='5'>";
        $html .= "<tr><th>ID</th><th>Show Name</th><th>Scheduled At</th><th>Status</th><th>Should Play?</th></tr>";
        foreach ($schedules as $s) {
            $shouldPlay = $s->scheduled_at <= now() ? 'YES' : 'NO';
            $color = $shouldPlay === 'YES' ? 'green' : 'orange';
            $html .= "<tr>";
            $html .= "<td>{$s->id}</td>";
            $html .= "<td>{$s->show->name}</td>";
            $html .= "<td>{$s->scheduled_at->format('Y-m-d H:i:s')}</td>";
            $html .= "<td>{$s->status}</td>";
            $html .= "<td style='color:{$color};font-weight:bold'>{$shouldPlay}</td>";
            $html .= "</tr>";
        }
        $html .= "</table>";
    }
    
    $html .= "<h2>Test Scheduler API:</h2>";
    $html .= "<button onclick='testScheduler()'>Run Scheduler Now</button>";
    $html .= "<div id='result'></div>";
    
    $html .= "<script>
    function testScheduler() {
        document.getElementById('result').innerHTML = 'Running...';
        fetch('/api/scheduler/run')
            .then(r => r.json())
            .then(data => {
                document.getElementById('result').innerHTML = '<pre>' + JSON.stringify(data, null, 2) + '</pre>';
            })
            .catch(err => {
                document.getElementById('result').innerHTML = '<p style=\"color:red\">Error: ' + err + '</p>';
            });
    }
    </script>";
    
    return $html;
});

// Scheduler API - Check and play scheduled shows
Route::get('/api/scheduler/run', function () {
    try {
        $now = now();
        
        // Find schedules that should play now (within last 10 seconds window)
        $schedules = ShowSchedule::where('status', 'pending')
            ->where('scheduled_at', '<=', $now)
            ->where('scheduled_at', '>=', $now->copy()->subSeconds(10)) // 10 second window
            ->with('show')
            ->get();

        $played = 0;
        foreach ($schedules as $schedule) {
            // Mark as playing first
            $schedule->update(['status' => 'playing']);

            // Store in cache with LONG duration for frontend polling to catch it
            Cache::put('last_played_show_' . $schedule->show->id, [
                'show_id' => $schedule->show->id,
                'show_name' => $schedule->show->name,
                'audio_file' => $schedule->show->audio_file,
                'duration' => $schedule->show->duration ?? 180,
                'played_at' => now()->toIso8601String(),
                'schedule_id' => $schedule->id,
            ], 120); // Keep for 2 minutes
            
            // Also put in global cache
            Cache::put('last_played_show', [
                'show_id' => $schedule->show->id,
                'show_name' => $schedule->show->name,
                'audio_file' => $schedule->show->audio_file,
                'duration' => $schedule->show->duration ?? 180,
                'played_at' => now()->toIso8601String(),
            ], 120);
            
            $played++;

            // Mark as completed after small delay (give frontend time to catch it)
            dispatch(function() use ($schedule) {
                sleep(5); // Wait 5 seconds
                $schedule->update(['status' => 'completed']);
            })->afterResponse();
            
            ActivityLog::create([
                'action' => 'Scheduled Show Played',
                'description' => "Auto-played scheduled show: {$schedule->show->name} at " . $schedule->scheduled_at->format('H:i'),
                'ip_address' => request()->ip(),
            ]);
            
            \Log::info("Scheduler: Triggered show #{$schedule->show->id} ({$schedule->show->name})");
        }

        return response()->json([
            'success' => true,
            'message' => "Checked {$schedules->count()} schedules, played {$played}",
            'time' => now()->toIso8601String(),
            'played_shows' => $schedules->pluck('show.name'),
        ]);
    } catch (Exception $e) {
        \Log::error("Scheduler error: " . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
            'time' => now()->toIso8601String(),
        ], 500);
    }
});

// Get current playing show (for audio auto-play)
Route::get('/api/show/current-playing', function () {
    $lastPlayed = Cache::get('last_played_show');

    if ($lastPlayed) {
        // Check if played within duration of show (or max 10 minutes)
        $playedAt = Carbon::parse($lastPlayed['played_at']);
        $duration = $lastPlayed['duration'] ?? 180; // default 3 minutes in seconds
        $maxDuration = min($duration, 600); // max 10 minutes
        
        $isRecent = $playedAt->diffInSeconds(now()) < $maxDuration;

        return response()->json([
            'playing' => $isRecent,
            'show_id' => $lastPlayed['show_id'],
            'show_name' => $lastPlayed['show_name'],
            'audio_url' => $lastPlayed['audio_file'] ? asset($lastPlayed['audio_file']) : null,
            'played_at' => $lastPlayed['played_at'],
            'duration' => $duration,
        ]);
    }

    return response()->json([
        'playing' => false,
        'show_id' => null,
        'show_name' => null,
        'audio_url' => null,
    ]);
});

// NEW: Get pending schedule count for a show (for real-time counter update)
Route::get('/api/show/{id}/pending-count', function ($id) {
    $count = ShowSchedule::where('show_id', $id)
        ->where('status', 'pending')
        ->count();
    
    return response()->json([
        'show_id' => $id,
        'count' => $count,
    ]);
});

// NEW: FAST Audio Upload (Native, No Livewire Chunking!)
Route::post('/api/upload-audio-fast', function (Illuminate\Http\Request $request) {
    try {
        \Log::info('[FAST UPLOAD] Starting upload...');
        
        $request->validate([
            'audioFile' => 'required|file|mimes:mp3,wav,ogg,m4a|max:10240', // Max 10MB
        ]);
        
        $file = $request->file('audioFile');
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '_' . uniqid() . '.' . $extension;
        
        // Store directly to public/storage/audio (FAST!)
        $path = $file->storeAs('audio', $filename, 'public');
        
        \Log::info('[FAST UPLOAD] File saved: ' . $path);
        
        return response()->json([
            'success' => true,
            'path' => $path,
            'filename' => $file->getClientOriginalName(),
            'size' => $file->getSize(),
        ]);
        
    } catch (\Exception $e) {
        \Log::error('[FAST UPLOAD] Error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
})->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// NEW: FAST Audio Streaming Route (bypass slow PHP file serving)
Route::get('/api/audio/{filename}', function ($filename) {
    $path = storage_path('app/public/audio/' . $filename);
    
    \Log::info('[AUDIO ROUTE] Requested file: ' . $filename);
    \Log::info('[AUDIO ROUTE] Full path: ' . $path);
    \Log::info('[AUDIO ROUTE] File exists: ' . (file_exists($path) ? 'YES' : 'NO'));
    
    if (!file_exists($path)) {
        \Log::error('[AUDIO ROUTE] File not found: ' . $path);
        
        // Try alternative paths
        $altPath1 = storage_path('app/audio/' . $filename);
        $altPath2 = public_path('storage/audio/' . $filename);
        
        \Log::info('[AUDIO ROUTE] Trying alternative path 1: ' . $altPath1 . ' - ' . (file_exists($altPath1) ? 'EXISTS' : 'NOT FOUND'));
        \Log::info('[AUDIO ROUTE] Trying alternative path 2: ' . $altPath2 . ' - ' . (file_exists($altPath2) ? 'EXISTS' : 'NOT FOUND'));
        
        abort(404, 'Audio file not found: ' . $filename);
    }
    
    // Determine MIME type
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $mimeTypes = [
        'mp3' => 'audio/mpeg',
        'wav' => 'audio/wav',
        'ogg' => 'audio/ogg',
        'm4a' => 'audio/mp4',
    ];
    $mimeType = $mimeTypes[$extension] ?? 'audio/mpeg';
    
    // Stream with proper headers for audio
    return response()->file($path, [
        'Content-Type' => $mimeType,
        'Accept-Ranges' => 'bytes',
        'Cache-Control' => 'public, max-age=3600',
    ]);
})->where('filename', '.*\.(mp3|wav|ogg|m4a)$');

// FIX: Fast schedule creation with proper response handling
Route::post('/api/schedule/create', function () {
    $showId = request()->input('show_id');
    $date = request()->input('date');
    $time = request()->input('time');
    
    if (!$showId || !$date || !$time) {
        return response()->json(['success' => false, 'message' => 'Missing data'], 400);
    }
    
    $scheduledAt = Carbon::parse($date.' '.$time);
    
    if ($scheduledAt->lt(now()->subMinute())) {
        return response()->json(['success' => false, 'message' => 'Past time'], 400);
    }
    
    // Save to database immediately
    try {
        $schedule = ShowSchedule::create([
            'show_id' => $showId,
            'scheduled_at' => $scheduledAt,
            'status' => 'pending',
        ]);
        
        return response()->json([
            'success' => true,
            'message' => 'Scheduled!',
            'schedule' => $schedule
        ]);
        
    } catch (\Exception $e) {
        \Log::error('Schedule error: ' . $e->getMessage());
        return response()->json([
            'success' => false, 
            'message' => $e->getMessage()
        ], 500);
    }
    
})->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);

// Quick Power Control
Route::post('/api/quick/power-on', function () {
    $esp32Service = app(Esp32Service::class);

    // Turn on with white color
    $success = $esp32Service->setColor(255, 255, 255);
    $esp32Service->setBrightness(255);
    
    // UPDATE DATABASE - Set LED as ON
    $ledState = \App\Models\LedState::first();
    if ($ledState) {
        $ledState->update([
            'red' => 255,
            'green' => 255,
            'blue' => 255,
            'brightness' => 100,
            'is_on' => true,
        ]);
    }

    // Log activity
    ActivityLog::create([
        'action' => 'Quick Power ON',
        'description' => 'Turned on lights via quick control',
        'ip_address' => request()->ip(),
    ]);

    return response()->json([
        'success' => $success,
        'message' => $success ? 'Lights turned ON' : 'Failed to turn on lights',
    ]);
});

Route::post('/api/quick/power-off', function () {
    $esp32Service = app(Esp32Service::class);

    // Turn off all
    $success = $esp32Service->turnOffAll();
    
    // UPDATE DATABASE - Set LED as OFF
    $ledState = \App\Models\LedState::first();
    if ($ledState) {
        $ledState->update([
            'red' => 0,
            'green' => 0,
            'blue' => 0,
            'is_on' => false,
        ]);
    }
    
    // Set all pumps to OFF
    \App\Models\PumpState::query()->update(['is_on' => false, 'speed' => 0]);

    // Log activity
    ActivityLog::create([
        'action' => 'Quick Power OFF',
        'description' => 'Turned off all via quick control',
        'ip_address' => request()->ip(),
    ]);

    return response()->json([
        'success' => $success,
        'message' => $success ? 'All turned OFF' : 'Failed to turn off',
    ]);
});

// NEW: Sync LED State - Update database dengan status actual dari manual control
Route::post('/api/led/sync-state', function () {
    $red = request()->input('red', 0);
    $green = request()->input('green', 0);
    $blue = request()->input('blue', 0);
    $brightness = request()->input('brightness', 100);
    $isOn = request()->input('is_on', false);
    
    $ledState = \App\Models\LedState::first();
    if (!$ledState) {
        $ledState = \App\Models\LedState::create([
            'red' => $red,
            'green' => $green,
            'blue' => $blue,
            'brightness' => $brightness,
            'is_on' => $isOn,
        ]);
    } else {
        $ledState->update([
            'red' => $red,
            'green' => $green,
            'blue' => $blue,
            'brightness' => $brightness,
            'is_on' => $isOn,
        ]);
    }
    
    return response()->json([
        'success' => true,
        'led_state' => $ledState,
    ]);
});

// NEW: Sync Pump State
Route::post('/api/pump/sync-state', function () {
    $pumpId = request()->input('pump_id');
    $speed = request()->input('speed', 0);
    $isOn = request()->input('is_on', false);
    
    $pumpState = \App\Models\PumpState::where('pump_number', $pumpId)->first();
    if ($pumpState) {
        $pumpState->update([
            'speed' => $speed,
            'is_on' => $isOn,
        ]);
    }
    
    return response()->json([
        'success' => true,
        'pump_state' => $pumpState,
    ]);
});
