<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - ThreatLens</title>

    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v=5">

    <style>
        .activity-section {
            margin-top: 45px;
        }

        .activity-section .section-title {
            margin-bottom: 20px;
        }

        .activity-section .section-title p {
            color: #89939c;
            font-size: 13px;
            margin-top: 8px;
        }

        .activity-card {
            background: #101820;
            border: 1px solid #26343c;
            border-radius: 12px;
            padding: 25px;
        }

        .activity-chart {
            position: relative;
            width: 100%;
            height: 320px;
        }

        @media (max-width: 768px) {
            .activity-chart {
                height: 250px;
            }
        }

        .threat-section {
            margin-top: 40px;
        }

        .threat-section .section-title {
            margin-bottom: 20px;
        }

        .threat-section .section-title p {
            color: #89939c;
            font-size: 13px;
            margin-top: 8px;
        }

        .threat-card {
            display: flex;
            align-items: center;
            gap: 50px;
            background: #101820;
            border: 1px solid #26343c;
            border-radius: 12px;
            padding: 25px;
        }

        .threat-chart {
            position: relative;
            width: 260px;
            height: 260px;
        }

        .threat-summary {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        .threat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #e5e7eb;
            font-size: 14px;
        }

        .threat-item strong {
            margin-left: auto;
            font-size: 18px;
        }

        .threat-dot {
            width: 11px;
            height: 11px;
            border-radius: 50%;
        }

        .threat-dot.low {
            background: #18d6a0;
        }

        .threat-dot.medium {
            background: #f5b942;
        }

        .threat-dot.high {
            background: #ff5c68;
        }

        @media (max-width: 650px) {
            .threat-card {
                flex-direction: column;
                gap: 25px;
            }

            .threat-chart {
                width: 220px;
                height: 220px;
            }

            .threat-summary {
                width: 100%;
            }
        }

        .recent-section {
            margin-top: 45px;
        }

        .recent-section .section-title {
            margin-bottom: 20px;
        }

        .recent-section .section-title p {
            color: #89939c;
            font-size: 13px;
            margin-top: 8px;
        }

        .recent-table-wrapper {
            width: 100%;
            overflow-x: auto;
            background: #101820;
            border: 1px solid #26343c;
            border-radius: 12px;
        }

        .recent-table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        .recent-table th,
        .recent-table td {
            padding: 17px;
            text-align: left;
            border-bottom: 1px solid #26343c;
            font-size: 13px;
        }

        .recent-table th {
            color: #18d6a0;
            font-size: 12px;
        }

        .recent-table td {
            color: #e5e7eb;
        }

        .target-cell {
            max-width: 260px;
            overflow-wrap: anywhere;
        }

        .type-badge {
            padding: 5px 10px;
            border-radius: 5px;
            background: #172b35;
            color: #579bff;
            font-size: 11px;
            font-weight: bold;
        }

        .recent-status,
        .risk-badge {
            display: inline-block;
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 11px;
            font-weight: bold;
        }

        .recent-status.completed,
        .risk-badge.low {
            background: #123c30;
            color: #18d6a0;
        }

        .recent-status.failed {
            background: #451f25;
            color: #ff6b75;
        }

        .recent-status.pending,
        .risk-badge.medium {
            background: #453719;
            color: #f5b942;
        }

        .risk-badge.high {
            background: #451f25;
            color: #ff5c68;
        }

        .risk-badge.unknown {
            background: #26343c;
            color: #9ca3af;
        }

        .view-detail {
            color: #18d6a0;
            text-decoration: none;
            font-weight: bold;
        }

        .view-detail:hover {
            text-decoration: underline;
        }

        .empty-data {
            text-align: center !important;
            color: #89939c !important;
            padding: 30px !important;
        }


        /* MOBILE HAMBURGER + SIDEBAR DRAWER */
        .mobile-menu-btn {
            display: none;
            width: 42px;
            height: 42px;
            align-items: center;
            justify-content: center;
            background: var(--surface, #101820);
            color: var(--green, #18d6a0);
            border: 1px solid var(--border, #26343c);
            border-radius: 9px;
            font-size: 23px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 14px;
            min-width: 0;
        }

        .sidebar-overlay {
            display: none;
        }

        @media screen and (max-width: 700px) {
            .mobile-menu-btn {
                display: flex !important;
            }

            .topbar-left {
                display: flex;
                align-items: center;
                gap: 12px;
            }

            .sidebar {
                position: fixed !important;
                top: 0 !important;
                left: 0 !important;
                bottom: 0 !important;
                height: 100vh !important;
                max-height: 100vh !important;
                overflow-y: auto !important;
                z-index: 1001 !important;
                transform: translateX(-105%) !important;
                transition: transform 0.25s ease !important;
            }

            .sidebar.active {
                transform: translateX(0) !important;
            }

            .sidebar-overlay {
                display: none;
                position: fixed;
                inset: 0;
                width: 100%;
                height: 100%;
                background: rgba(0, 0, 0, 0.62);
                z-index: 1000;
            }

            .sidebar-overlay.active {
                display: block;
            }

            .main-content {
                width: 100%;
                min-width: 0;
                margin-left: 0 !important;
            }
        }

    </style>
</head>

<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('dashboard') }}" class="brand">
            <span>✦</span> ThreatLens
        </a>

        <div class="sidebar-label">MAIN MENU</div>

        <a href="{{ route('dashboard') }}" class="menu active">
            ▦ Dashboard
        </a>

        <a href="{{ route('url-scanner.index') }}" class="menu">
            ◎ URL Scanner
        </a>

        <a href="{{ route('ip-scanner.index') }}" class="menu">
            ⌘ IP Scanner
        </a>

        <a href="{{ route('domain-scanner.index') }}" class="menu">
            ◉ Domain Analyzer
        </a>

        <a href="{{ route('file-scanner.index') }}" class="menu">
            ▤ File Scanner
        </a>

        <a href="#" class="menu">
            ⌑ Password Checker
        </a>

        <div class="sidebar-label">MANAGEMENT</div>

        <a href="{{ route('url-scanner.history') }}" class="menu">
            ◷ URL Scan History
        </a>

        <a href="{{ route('ip-scanner.history') }}" class="menu">
            ◷ IP Scan History
        </a>

        <a href="{{ route('domain-scanner.history') }}" class="menu">
            ◷ Domain Scan History
        </a>

        <a href="{{ route('file-scanner.history') }}" class="menu">
            ◷ File Scan History
        </a>

        <a href="#" class="menu">▧ Reports</a>
        <a href="#" class="menu">⚙ Settings</a>

        <!-- USER INFORMATION -->
        <div class="sidebar-bottom">

            <div class="user-info">

                <div class="avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>{{ auth()->user()->email }}</small>
                </div>

            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-btn">
                    ↪ Logout
                </button>
            </form>

        </div>

    </aside>

    <!-- MOBILE SIDEBAR OVERLAY -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div class="topbar-left">

                <button
                    type="button"
                    class="mobile-menu-btn"
                    id="sidebarToggle"
                    aria-label="Open navigation menu"
                    aria-expanded="false">
                    ☰
                </button>

                <div>
                    <span class="breadcrumb">
                        Workspace / Dashboard
                    </span>

                    <h2>Security Overview</h2>
                </div>

            </div>

            <div class="topbar-right">

                <span class="system-status">
                    ● SYSTEM ONLINE
                </span>

                <div class="top-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

            </div>

        </header>


        <!-- WELCOME SECTION -->
        <section class="welcome">

            <div>

                <span class="eyebrow">
                    THREATLENS SECURITY PLATFORM
                </span>

                <h1>
                    Welcome back, {{ auth()->user()->name }}!
                </h1>

                <p>
                    Monitor your security activities from one integrated platform.
                </p>

            </div>

        </section>


        <!-- STATISTICS -->
        <section class="stats-grid">

            <div class="stat-card">

                <span>TOTAL SCANS</span>

                <h2>{{ $totalScans }}</h2>

                <small>
                    {{ $totalUrlScans }} URL ·
                    {{ $totalIpScans }} IP ·
                    {{ $totalDomainScans }} Domain ·
                    {{ $totalFileScans }} File
                </small>

                <div class="stat-icon">⌕</div>

            </div>


            <div class="stat-card">

                <span>THREATS DETECTED</span>

                <h2>{{ $threatsDetected }}</h2>

                <small>
                    Scans with malicious or suspicious detections
                </small>

                <div class="stat-icon">⚠</div>

            </div>


            <div class="stat-card">

                <span>SAFE RESULTS</span>

                <h2>{{ $safeResults }}</h2>

                <small>
                    Completed scans with no detections
                </small>

                <div class="stat-icon">✓</div>

            </div>


            <div class="stat-card">

                <span>SCAN CATEGORIES</span>

                <h2>5</h2>

                <small>
                    Available analysis modules
                </small>

                <div class="stat-icon">▦</div>

            </div>

        </section>


        <!-- SCAN ACTIVITY CHART -->
        <section class="activity-section">

            <div class="section-title">
                <div>
                    <span class="eyebrow">SECURITY ANALYTICS</span>
                    <h2>Scan Activity</h2>
                    <p>All security scanning activity over the last 7 days.</p>
                </div>

                <span class="module-count">LAST 7 DAYS</span>
            </div>

            <div class="activity-card">
                <div class="activity-chart">
                    <canvas id="scanActivityChart"></canvas>
                </div>
            </div>

        </section>


        <!-- THREAT DISTRIBUTION -->
        <section class="threat-section">

            <div class="section-title">
                <div>
                    <span class="eyebrow">THREAT ANALYTICS</span>
                    <h2>Threat Distribution</h2>
                    <p>Distribution of detected security risk levels.</p>
                </div>
            </div>

            <div class="threat-card">

                <div class="threat-chart">
                    <canvas id="threatDistributionChart"></canvas>
                </div>

                <div class="threat-summary">

                    <div class="threat-item">
                        <span class="threat-dot low"></span>
                        <span>Low Risk</span>
                        <strong>{{ $lowRisk }}</strong>
                    </div>

                    <div class="threat-item">
                        <span class="threat-dot medium"></span>
                        <span>Medium Risk</span>
                        <strong>{{ $mediumRisk }}</strong>
                    </div>

                    <div class="threat-item">
                        <span class="threat-dot high"></span>
                        <span>High Risk</span>
                        <strong>{{ $highRisk }}</strong>
                    </div>

                </div>

            </div>

        </section>


        <!-- RECENT SCAN ACTIVITY -->
        <section class="recent-section">

            <div class="section-title">
                <div>
                    <span class="eyebrow">ACTIVITY MONITORING</span>
                    <h2>Recent Scan Activity</h2>
                    <p>Latest 5 security scanning activities.</p>
                </div>

                <span class="module-count">LATEST SCANS</span>
            </div>

            <div class="recent-table-wrapper">
                <table class="recent-table">

                    <thead>
                        <tr>
                            <th>Target</th>
                            <th>Type</th>
                            <th>Date</th>
                            <th>Status</th>
                            <th>Risk Level</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($recentScans as $scan)
                            <tr>

                                <td class="target-cell">
                                    {{ $scan->target }}
                                </td>

                                <td>
                                    <span class="type-badge">
                                        {{ $scan->type }}
                                    </span>
                                </td>

                                <td>
                                    {{ $scan->created_at->format('d/m/Y H:i') }}
                                </td>

                                <td>
                                    <span class="recent-status {{ $scan->status }}">
                                        {{ ucfirst($scan->status) }}
                                    </span>
                                </td>

                                <td>
                                    <span class="risk-badge {{ $scan->risk_level ?? 'unknown' }}">
                                        {{ strtoupper($scan->risk_level ?? '-') }}
                                    </span>
                                </td>

                                <td>
                                    @if ($scan->type === 'URL')
                                        <a href="{{ route('url-scanner.detail', $scan->id) }}"
                                           class="view-detail">
                                            View Detail
                                        </a>

                                    @elseif ($scan->type === 'IP')
                                        <a href="{{ route('ip-scanner.detail', $scan->id) }}"
                                           class="view-detail">
                                            View Detail
                                        </a>

                                    @elseif ($scan->type === 'DOMAIN')
                                        <a href="{{ route('domain-scanner.detail', $scan->id) }}"
                                           class="view-detail">
                                            View Detail
                                        </a>

                                    @elseif ($scan->type === 'FILE')
                                        <a href="{{ route('file-scanner.detail', $scan->id) }}"
                                           class="view-detail">
                                            View Detail
                                        </a>

                                    @else
                                        <span class="view-detail">-</span>
                                    @endif
                                </td>

                            </tr>

                        @empty
                            <tr>
                                <td colspan="6" class="empty-data">
                                    No scan activity available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

        </section>


        <!-- MODULE TITLE -->
        <section class="section-title">

            <div>
                <span class="eyebrow">
                    SECURITY TOOLS
                </span>

                <h2>Analysis Modules</h2>
            </div>

            <span class="module-count">
                05 MODULES
            </span>

        </section>


        <!-- MODULES GRID -->
        <section class="modules-grid">

            <!-- URL SCANNER -->
            <a href="{{ route('url-scanner.index') }}"
               class="module-card"
               style="text-decoration: none; color: inherit;">

                <div class="module-icon">↗</div>

                <h3>URL Scanner</h3>

                <p>
                    Analyze suspicious URLs and identify potential phishing threats.
                </p>

                <span class="coming-soon">
                    ACTIVE MODULE
                </span>

            </a>


            <!-- IP SCANNER -->
            <a href="{{ route('ip-scanner.index') }}"
               class="module-card"
               style="text-decoration: none; color: inherit;">

                <div class="module-icon">⌘</div>

                <h3>IP Scanner</h3>

                <p>
                    Examine IP addresses and identify potential security risks.
                </p>

                <span class="coming-soon">
                    ACTIVE MODULE
                </span>

            </a>


            <!-- DOMAIN ANALYZER -->
            <a href="{{ route('domain-scanner.index') }}"
               class="module-card"
               style="text-decoration: none; color: inherit;">

                <div class="module-icon">◉</div>

                <h3>Domain Analyzer</h3>

                <p>
                    Analyze domain reputation, DNS records, and security threats.
                </p>

                <span class="coming-soon">
                    ACTIVE MODULE
                </span>

            </a>


            <!-- FILE SCANNER -->
            <a href="{{ route('file-scanner.index') }}"
               class="module-card"
               style="text-decoration: none; color: inherit;">

                <div class="module-icon">▤</div>

                <h3>File Scanner</h3>

                <p>
                    Analyze file hashes and identify suspicious file indicators.
                </p>

                <span class="coming-soon">
                    ACTIVE MODULE
                </span>

            </a>


            <!-- PASSWORD CHECKER -->
            <div class="module-card">

                <div class="module-icon">⌑</div>

                <h3>Password Checker</h3>

                <p>
                    Evaluate password strength and improve account security.
                </p>

                <span class="coming-soon">
                    COMING SOON
                </span>

            </div>

        </section>


        <!-- FOOTER -->
        <footer>
            © 2026 ThreatLens. Digital Security Analysis Platform.
        </footer>

    </main>

</div>


<!-- MOBILE SIDEBAR JAVASCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.querySelector('.sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if (!sidebar || !toggle || !overlay) return;

    function openSidebar() {
        sidebar.classList.add('active');
        overlay.classList.add('active');
        toggle.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        sidebar.classList.remove('active');
        overlay.classList.remove('active');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('active')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay.addEventListener('click', closeSidebar);

    sidebar.querySelectorAll('.menu').forEach(function (menu) {
        menu.addEventListener('click', closeSidebar);
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeSidebar();
    });

});
</script>

<!-- CHART.JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    if (typeof Chart === 'undefined') {
        console.error('Chart.js gagal dimuat. Periksa koneksi internet atau CDN.');
        return;
    }

    // SCAN ACTIVITY CHART
    const activityCanvas = document.getElementById('scanActivityChart');

    if (activityCanvas) {

        const activityLabels = @json($activityLabels);

        new Chart(activityCanvas, {
            type: 'line',

            data: {
                labels: activityLabels,

                datasets: [
                    {
                        label: 'URL Scans',
                        data: @json($urlActivityData),
                        borderColor: '#18d6a0',
                        backgroundColor: 'rgba(24, 214, 160, 0.08)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'IP Scans',
                        data: @json($ipActivityData),
                        borderColor: '#579bff',
                        backgroundColor: 'rgba(87, 155, 255, 0.08)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Domain Scans',
                        data: @json($domainActivityData),
                        borderColor: '#f5b942',
                        backgroundColor: 'rgba(245, 185, 66, 0.06)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'File Scans',
                        data: @json($fileActivityData),
                        borderColor: '#b48aff',
                        backgroundColor: 'rgba(180, 138, 255, 0.06)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true
                    }
                ]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: '#e5e7eb',
                            usePointStyle: true,
                            padding: 20
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: '#89939c'
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.05)'
                        }
                    },

                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#89939c',
                            precision: 0,
                            stepSize: 1
                        },
                        grid: {
                            color: 'rgba(255,255,255,0.05)'
                        }
                    }
                }
            }
        });
    }


    // THREAT DISTRIBUTION CHART
    const threatCanvas = document.getElementById('threatDistributionChart');

    if (threatCanvas) {

        new Chart(threatCanvas, {
            type: 'doughnut',

            data: {
                labels: ['Low Risk', 'Medium Risk', 'High Risk'],

                datasets: [{
                    data: [
                        @json($lowRisk),
                        @json($mediumRisk),
                        @json($highRisk)
                    ],

                    backgroundColor: [
                        '#18d6a0',
                        '#f5b942',
                        '#ff5c68'
                    ],

                    borderColor: '#101820',
                    borderWidth: 4,
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                cutout: '70%'
            }
        });

    } else {
        console.error('Canvas threatDistributionChart tidak ditemukan.');
    }

});
</script>

</body>
</html>
