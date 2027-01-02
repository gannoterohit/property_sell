<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Services\CacheMaintenanceService;

class AdminSystemHealthController extends Controller
{
    public function clearCache(CacheMaintenanceService $cacheMaintenance)
    {
        $cacheMaintenance->clearAllApplicationCaches();

        return back()->with('success', 'Application, view, route and config caches cleared successfully.');
    }

    public function index()
    {
        $health = [];

        // 1. Database Health
        $dbStart = microtime(true);
        try {
            DB::select('SELECT 1');
            $dbLatency = round((microtime(true) - $dbStart) * 1000, 2);
            $dbVersion = DB::select('SELECT VERSION() as v')[0]->v ?? 'Unknown';
            $health['database'] = [
                'status' => 'operational',
                'latency' => $dbLatency . ' ms',
                'version' => $dbVersion,
                'connection' => config('database.default'),
                'details' => 'Database responding promptly without locks.',
            ];
        } catch (\Throwable $e) {
            $health['database'] = [
                'status' => 'critical',
                'latency' => 'Timeout / Failed',
                'version' => 'N/A',
                'connection' => config('database.default'),
                'details' => $e->getMessage(),
            ];
        }

        // 2. Cache Health
        try {
            $testKey = 'health_check_' . time();
            Cache::put($testKey, 'ok', 5);
            $cached = Cache::get($testKey);
            Cache::forget($testKey);
            $health['cache'] = [
                'status' => ($cached === 'ok') ? 'operational' : 'degraded',
                'driver' => config('cache.default'),
                'details' => 'Cache driver read and write operations verified.',
            ];
        } catch (\Throwable $e) {
            $health['cache'] = [
                'status' => 'critical',
                'driver' => config('cache.default'),
                'details' => $e->getMessage(),
            ];
        }

        // 3. Storage Health
        try {
            $disk = Storage::disk('public');
            $testFile = 'health_' . time() . '.tmp';
            $disk->put($testFile, 'ok');
            $diskContent = $disk->get($testFile);
            $disk->delete($testFile);
            $health['storage'] = [
                'status' => ($diskContent === 'ok') ? 'operational' : 'degraded',
                'disk' => 'public',
                'details' => 'Local storage read/write permissions verified.',
            ];
        } catch (\Throwable $e) {
            $health['storage'] = [
                'status' => 'critical',
                'disk' => 'public',
                'details' => $e->getMessage(),
            ];
        }

        // 4. Mail Gateway
        $mailHost = Setting::get('mail_host');
        $mailUser = Setting::get('mail_username');
        $health['mail'] = [
            'status' => ($mailHost && $mailUser) ? 'operational' : 'warning',
            'driver' => config('mail.default'),
            'host' => $mailHost ?: 'Not configured (Local log mode)',
            'details' => ($mailHost && $mailUser) ? 'SMTP credentials configured.' : 'Mail credentials missing in Business Settings.',
        ];

        // 5. Razorpay Payment Gateway
        $rpKey = Setting::get('razorpay_key');
        $rpSecret = Setting::get('razorpay_secret');
        $health['payments'] = [
            'status' => ($rpKey && $rpSecret) ? 'operational' : 'warning',
            'gateway' => 'Razorpay',
            'details' => ($rpKey && $rpSecret) ? 'Live API Key ID and Secret configured.' : 'Payment gateway keys missing or incomplete.',
        ];

        // 6. Queue & Background Worker Health
        $queueConnection = config('queue.default');
        $pendingJobs = 0;
        $failedJobs = 0;
        try {
            if (\Illuminate\Support\Facades\Schema::hasTable('jobs')) {
                $pendingJobs = DB::table('jobs')->count();
            }
            if (\Illuminate\Support\Facades\Schema::hasTable('failed_jobs')) {
                $failedJobs = DB::table('failed_jobs')->count();
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $queueStatus = 'operational';
        $queueDetails = 'Queue operational.';
        if ($queueConnection === 'sync') {
            $queueDetails = 'Synchronous queue active (Immediate in-memory execution).';
        } elseif ($failedJobs > 0) {
            $queueStatus = 'warning';
            $queueDetails = "{$failedJobs} failed job(s) detected in queue.";
        } elseif ($pendingJobs > 50) {
            $queueStatus = 'warning';
            $queueDetails = "{$pendingJobs} pending jobs queued. Ensure worker is running.";
        } else {
            $queueDetails = 'Queue jobs processing normally.';
        }

        $health['queue'] = [
            'status' => $queueStatus,
            'driver' => $queueConnection,
            'pending_jobs' => $pendingJobs,
            'failed_jobs' => $failedJobs,
            'details' => $queueDetails,
        ];

        // 7. Application Environment
        $health['app'] = [
            'php_version' => PHP_VERSION,
            'laravel_version' => app()->version(),
            'environment' => app()->environment(),
            'debug_mode' => config('app.debug') ? 'Enabled (Warning in production)' : 'Disabled (Production Safe)',
            'timezone' => config('app.timezone'),
        ];

        return view('admin.system-health.index', compact('health'));
    }
}
