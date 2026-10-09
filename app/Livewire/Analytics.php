<?php

namespace App\Livewire;

use App\Models\ActivityLog;
use App\Models\PowerLog;
use App\Models\Show;
use App\Models\ShowSchedule;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class Analytics extends Component
{
    public $activityLogs;
    public $dailyUsage;
    public $schedulesByHour;
    public $activityByType;
    public $schedulesByStatus;
    
    // Pagination for activity logs
    public $currentPage = 1;
    public $perPage = 50;
    public $totalPages = 1;
    
    // Stats
    public $totalShows;
    public $totalSchedules;
    public $completedSchedules;
    public $pendingSchedules;
    public $totalActivities;
    public $topPlayedShows;

    public function mount()
    {
        $this->loadAnalytics();
    }

    public function loadAnalytics()
    {
        // ALL DATA FROM REAL DATABASE - NO DUMMY DATA!
        
        // Calculate total pages for activity logs
        $totalActivityCount = ActivityLog::count();
        $this->totalPages = ceil($totalActivityCount / $this->perPage);
        
        // Ensure current page is valid
        if ($this->currentPage < 1) {
            $this->currentPage = 1;
        }
        if ($this->currentPage > $this->totalPages && $this->totalPages > 0) {
            $this->currentPage = $this->totalPages;
        }
        
        // Activity logs with pagination
        $this->activityLogs = ActivityLog::orderBy('created_at', 'desc')
            ->skip(($this->currentPage - 1) * $this->perPage)
            ->take($this->perPage)
            ->get();
        
        // Stats - Cache only primitive values (safe to cache)
        $this->totalShows = Cache::remember('analytics_total_shows', 60, fn() => Show::count());
        $this->totalSchedules = Cache::remember('analytics_total_schedules', 60, fn() => ShowSchedule::count());
        $this->completedSchedules = Cache::remember('analytics_completed', 60, fn() => ShowSchedule::where('status', 'completed')->count());
        $this->pendingSchedules = Cache::remember('analytics_pending', 60, fn() => ShowSchedule::where('status', 'pending')->count());
        $this->totalActivities = Cache::remember('analytics_activities', 60, fn() => ActivityLog::count());
        
        // Daily Activity Trend (REAL DATA - Last 30 days)
        $this->dailyUsage = ActivityLog::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('count(*) as count')
        )
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->get();
        
        // Schedules by Hour (REAL DATA - When people schedule shows)
        $this->schedulesByHour = ShowSchedule::select(
            DB::raw('HOUR(scheduled_at) as hour'),
            DB::raw('count(*) as count')
        )
            ->groupBy('hour')
            ->orderBy('hour', 'asc')
            ->get();
        
        // Top played shows (REAL DATA from completed schedules)
        $topPlayedShows = ShowSchedule::select('show_id', DB::raw('count(*) as play_count'))
            ->where('status', 'completed')
            ->groupBy('show_id')
            ->orderBy('play_count', 'desc')
            ->with('show')
            ->take(5)
            ->get();
        
        // Auto-assign thumbnails alternating between only 2 images
        $availableImages = [
            'image/image copy 2.png',
            'image/image copy 3.png'
        ];
        
        foreach ($topPlayedShows as $index => $item) {
            if ($item->show && !$item->show->thumbnail) {
                $item->show->auto_thumbnail = $availableImages[$index % 2];
            }
        }
        
        $this->topPlayedShows = $topPlayedShows;
        
        // Activity by type (REAL DATA - What actions are most common)
        $this->activityByType = ActivityLog::select('action', DB::raw('count(*) as count'))
            ->groupBy('action')
            ->orderBy('count', 'desc')
            ->take(8)
            ->get();
        
        // Schedules by Status (REAL DATA)
        $this->schedulesByStatus = ShowSchedule::select('status', DB::raw('count(*) as count'))
            ->groupBy('status')
            ->get();
    }
    
    // Pagination methods
    public function nextPage()
    {
        if ($this->currentPage < $this->totalPages) {
            $this->currentPage++;
            $this->loadAnalytics();
        }
    }
    
    public function previousPage()
    {
        if ($this->currentPage > 1) {
            $this->currentPage--;
            $this->loadAnalytics();
        }
    }
    
    public function goToPage($page)
    {
        if ($page >= 1 && $page <= $this->totalPages) {
            $this->currentPage = $page;
            $this->loadAnalytics();
        }
    }
    
    // Delete current page (50 records)
    public function deleteCurrentPage()
    {
        try {
            // Get IDs of current page records
            $idsToDelete = ActivityLog::orderBy('created_at', 'desc')
                ->skip(($this->currentPage - 1) * $this->perPage)
                ->take($this->perPage)
                ->pluck('id');
            
            // Delete the records
            $deletedCount = ActivityLog::whereIn('id', $idsToDelete)->delete();
            
            // Clear cache
            \Cache::forget('analytics_activities');
            
            // If current page is now empty, go to previous page
            if ($this->currentPage > 1 && $deletedCount > 0) {
                $remainingCount = ActivityLog::count();
                $newTotalPages = ceil($remainingCount / $this->perPage);
                
                if ($this->currentPage > $newTotalPages && $newTotalPages > 0) {
                    $this->currentPage = $newTotalPages;
                }
            }
            
            // Reload data
            $this->loadAnalytics();
            
            // Dispatch success message
            $this->dispatch('success', message: "Deleted {$deletedCount} activity logs from page {$this->currentPage}");
            
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Failed to delete logs: ' . $e->getMessage());
        }
    }
    
    // Delete all activity logs (with confirmation)
    public function deleteAllLogs()
    {
        try {
            $totalCount = ActivityLog::count();
            ActivityLog::truncate();
            
            // Clear cache
            \Cache::forget('analytics_activities');
            
            // Reset to page 1
            $this->currentPage = 1;
            $this->loadAnalytics();
            
            $this->dispatch('success', message: "Deleted all {$totalCount} activity logs!");
            
        } catch (\Exception $e) {
            $this->dispatch('error', message: 'Failed to delete all logs: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.analytics');
    }
}
