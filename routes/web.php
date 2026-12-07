
<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UrlScanController;
use App\Http\Controllers\IpScanController;
use App\Http\Controllers\FileScanController;
use App\Http\Controllers\DomainScanController;

use App\Models\UrlScan;
use App\Models\IpScan;
use App\Models\DomainScan;
use App\Models\FileScan;


// =====================================
// LANDING PAGE
// =====================================

Route::get('/', function () {
    return view('home');
})->name('home');


// =====================================
// AUTHENTICATION ROUTES
// =====================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

});


// =====================================
// PROTECTED ROUTES
// =====================================

Route::middleware('auth')->group(function () {


    // =====================================
    // DASHBOARD
    // =====================================

    Route::get('/dashboard', function () {

        $userId = Auth::id();


        // =====================================
        // MODEL SCANNER
        // =====================================

        $models = [
            'url' => UrlScan::class,
            'ip' => IpScan::class,
            'domain' => DomainScan::class,
            'file' => FileScan::class,
        ];


        // =====================================
        // TOTAL SCANS
        // =====================================

        $totalUrlScans = UrlScan::where('user_id', $userId)->count();

        $totalIpScans = IpScan::where('user_id', $userId)->count();

        $totalDomainScans = DomainScan::where('user_id', $userId)->count();

        $totalFileScans = FileScan::where('user_id', $userId)->count();

        $totalScans = $totalUrlScans
            + $totalIpScans
            + $totalDomainScans
            + $totalFileScans;


        // =====================================
        // THREATS DETECTED
        // =====================================

        $threatsDetected = 0;

        foreach ($models as $model) {

            $threatsDetected += $model::where('user_id', $userId)
                ->where('status', 'completed')
                ->where(function ($query) {
                    $query->where('malicious', '>', 0)
                        ->orWhere('suspicious', '>', 0);
                })
                ->count();

        }


        // =====================================
        // SAFE RESULTS
        // =====================================

        $safeResults = 0;

        foreach ($models as $model) {

            $safeResults += $model::where('user_id', $userId)
                ->where('status', 'completed')
                ->where('malicious', 0)
                ->where('suspicious', 0)
                ->count();

        }


        // =====================================
        // SCAN ACTIVITY - LAST 7 DAYS
        // =====================================

        $startDate = now()->subDays(6)->startOfDay();

        $endDate = now()->endOfDay();

        $activityCollections = [];

        foreach ($models as $type => $model) {

            $activityCollections[$type] = $model::where('user_id', $userId)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->selectRaw('DATE(created_at) as scan_date, COUNT(*) as total')
                ->groupBy('scan_date')
                ->pluck('total', 'scan_date');

        }


        // =====================================
        // ACTIVITY CHART DATA
        // =====================================

        $activityLabels = [];

        $urlActivityData = [];

        $ipActivityData = [];

        $domainActivityData = [];

        $fileActivityData = [];


        for ($i = 0; $i < 7; $i++) {

            $date = $startDate->copy()->addDays($i);

            $dateKey = $date->format('Y-m-d');

            $activityLabels[] = $date->format('d M');

            $urlActivityData[] = (int) (
                $activityCollections['url'][$dateKey] ?? 0
            );

            $ipActivityData[] = (int) (
                $activityCollections['ip'][$dateKey] ?? 0
            );

            $domainActivityData[] = (int) (
                $activityCollections['domain'][$dateKey] ?? 0
            );

            $fileActivityData[] = (int) (
                $activityCollections['file'][$dateKey] ?? 0
            );

        }


        // =====================================
        // THREAT DISTRIBUTION
        // =====================================

        $lowRisk = 0;

        $mediumRisk = 0;

        $highRisk = 0;


        foreach ($models as $model) {

            $riskCounts = $model::where('user_id', $userId)
                ->where('status', 'completed')
                ->selectRaw('risk_level, COUNT(*) as total')
                ->groupBy('risk_level')
                ->pluck('total', 'risk_level');

            $lowRisk += (int) ($riskCounts['low'] ?? 0);

            $mediumRisk += (int) ($riskCounts['medium'] ?? 0);

            $highRisk += (int) ($riskCounts['high'] ?? 0);

        }


        // =====================================
        // RECENT URL SCANS
        // =====================================

        $recentUrlScans = UrlScan::where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($scan) {

                return (object) [
                    'id' => $scan->id,
                    'target' => $scan->url,
                    'type' => 'URL',
                    'status' => $scan->status,
                    'risk_level' => $scan->risk_level,
                    'created_at' => $scan->created_at,
                ];

            });


        // =====================================
        // RECENT IP SCANS
        // =====================================

        $recentIpScans = IpScan::where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($scan) {

                return (object) [
                    'id' => $scan->id,
                    'target' => $scan->ip_address,
                    'type' => 'IP',
                    'status' => $scan->status,
                    'risk_level' => $scan->risk_level,
                    'created_at' => $scan->created_at,
                ];

            });


        // =====================================
        // RECENT DOMAIN SCANS
        // =====================================

        $recentDomainScans = DomainScan::where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($scan) {

                return (object) [
                    'id' => $scan->id,
                    'target' => $scan->domain,
                    'type' => 'DOMAIN',
                    'status' => $scan->status,
                    'risk_level' => $scan->risk_level,
                    'created_at' => $scan->created_at,
                ];

            });


        // =====================================
        // RECENT FILE SCANS
        // =====================================

        $recentFileScans = FileScan::where('user_id', $userId)
            ->latest()
            ->take(10)
            ->get()
            ->map(function ($scan) {

                return (object) [
                    'id' => $scan->id,
                    'target' => $scan->file_name,
                    'type' => 'FILE',
                    'status' => $scan->status,
                    'risk_level' => $scan->risk_level,
                    'created_at' => $scan->created_at,
                ];

            });


        // =====================================
        // MERGE RECENT SCANS
        // =====================================

        $recentScans = collect($recentUrlScans->all())
            ->merge($recentIpScans->all())
            ->merge($recentDomainScans->all())
            ->merge($recentFileScans->all())
            ->sortByDesc('created_at')
            ->take(5)
            ->values();


        // =====================================
        // RETURN DASHBOARD
        // =====================================

        return view('dashboard', compact(

            'totalUrlScans',
            'totalIpScans',
            'totalDomainScans',
            'totalFileScans',

            'totalScans',
            'threatsDetected',
            'safeResults',

            'activityLabels',

            'urlActivityData',
            'ipActivityData',
            'domainActivityData',
            'fileActivityData',

            'lowRisk',
            'mediumRisk',
            'highRisk',

            'recentScans'

        ));

    })->name('dashboard');


    // =====================================
    // LOGOUT
    // =====================================

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // =====================================
    // DOMAIN SCANNER
    // =====================================

    Route::get('/domain-scanner', [DomainScanController::class, 'index'])
        ->name('domain-scanner.index');

    Route::post('/domain-scanner/scan', [DomainScanController::class, 'scan'])
        ->middleware('throttle:5,1')
        ->name('domain-scanner.scan');

    Route::get('/domain-scanner/history', [DomainScanController::class, 'history'])
        ->name('domain-scanner.history');

    Route::get('/domain-scanner/{scan}/detail', [DomainScanController::class, 'detail'])
        ->name('domain-scanner.detail');


    // =====================================
    // URL SCANNER
    // =====================================

    Route::get('/url-scanner', function () {
        return view('scanner.url');
    })->name('url-scanner.index');

    Route::post('/url-scanner/scan', [UrlScanController::class, 'scan'])
        ->middleware('throttle:3,1')
        ->name('url-scanner.scan');

    Route::get('/url-scanner/history', [UrlScanController::class, 'history'])
        ->name('url-scanner.history');

    Route::get('/url-scanner/{scan}/result', [UrlScanController::class, 'result'])
        ->middleware('throttle:10,1')
        ->name('url-scanner.result');

    Route::get('/url-scanner/{scan}/detail', [UrlScanController::class, 'detail'])
        ->name('url-scanner.detail');


    // =====================================
    // IP SCANNER
    // =====================================

    Route::get('/ip-scanner', [IpScanController::class, 'index'])
        ->name('ip-scanner.index');

    Route::post('/ip-scanner/scan', [IpScanController::class, 'scan'])
        ->middleware('throttle:3,1')
        ->name('ip-scanner.scan');

    Route::get('/ip-scanner/history', [IpScanController::class, 'history'])
        ->name('ip-scanner.history');

    Route::get('/ip-scanner/{scan}/detail', [IpScanController::class, 'detail'])
        ->name('ip-scanner.detail');


    // =====================================
    // FILE SCANNER
    // =====================================

    Route::get('/file-scanner', [FileScanController::class, 'index'])
        ->name('file-scanner.index');

    Route::get('/file-scanner/history', [FileScanController::class, 'history'])
        ->name('file-scanner.history');

    Route::get('/file-scanner/{scan}/detail', [FileScanController::class, 'detail'])
        ->name('file-scanner.detail');

    Route::post('/file-scanner/scan', [FileScanController::class, 'scan'])
        ->middleware('throttle:5,1')
        ->name('file-scanner.scan');

    Route::post('/file-scanner/{scan}/upload', [FileScanController::class, 'uploadToVirusTotal'])
        ->middleware('throttle:3,1')
        ->name('file-scanner.upload');

    Route::get('/file-scanner/{scan}/result', [FileScanController::class, 'checkResult'])
        ->middleware('throttle:10,1')
        ->name('file-scanner.result');

});
