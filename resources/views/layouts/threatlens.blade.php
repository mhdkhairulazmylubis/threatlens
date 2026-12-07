<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'ThreatLens')</title>

    <!-- Main Dashboard CSS -->
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">

    <!-- CSS khusus setiap halaman -->
    @yield('styles')
</head>
<body>

<div class="dashboard-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a href="{{ route('dashboard') }}" class="brand">
            <span>✦</span> ThreatLens
        </a>

        <div class="sidebar-label">MAIN MENU</div>

        <a href="{{ route('dashboard') }}"
           class="menu {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            ▦ Dashboard
        </a>

        <a href="{{ route('url-scanner.index') }}"
           class="menu {{ request()->routeIs('url-scanner.index') ? 'active' : '' }}">
            ◎ URL Scanner
        </a>

        <a href="{{ route('ip-scanner.index') }}"
           class="menu {{ request()->routeIs('ip-scanner.index') ? 'active' : '' }}">
            ⌘ IP Scanner
        </a>

        <a href="{{ route('domain-scanner.index') }}"
           class="menu {{ request()->routeIs('domain-scanner.index') ? 'active' : '' }}">
            ◉ Domain Analyzer
        </a>

        <a href="{{ route('file-scanner.index') }}"
           class="menu {{ request()->routeIs('file-scanner.index') ? 'active' : '' }}">
            ▤ File Scanner
        </a>

        <a href="#" class="menu">
            ⌑ Password Checker
        </a>

        <div class="sidebar-label">MANAGEMENT</div>

        <a href="{{ route('url-scanner.history') }}"
           class="menu {{ request()->routeIs('url-scanner.history', 'url-scanner.result', 'url-scanner.detail') ? 'active' : '' }}">
            ◷ URL Scan History
        </a>

        <a href="{{ route('ip-scanner.history') }}"
           class="menu {{ request()->routeIs('ip-scanner.history', 'ip-scanner.detail') ? 'active' : '' }}">
            ◷ IP Scan History
        </a>

        <a href="{{ route('domain-scanner.history') }}"
           class="menu {{ request()->routeIs('domain-scanner.history', 'domain-scanner.detail') ? 'active' : '' }}">
            ◷ Domain Scan History
        </a>

        <a href="{{ route('file-scanner.history') }}"
        class="menu {{ request()->routeIs('file-scanner.history', 'file-scanner.detail') ? 'active' : '' }}">
            ▧ File Scan History
        </a>

        <a href="#" class="menu">
            ▧ Reports
        </a>

        <a href="#" class="menu">
            ⚙ Settings
        </a>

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

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <span class="breadcrumb">
                    Workspace / @yield('breadcrumb', 'Security Analysis')
                </span>

                <h2>
                    @yield('page-heading', 'Security Analysis')
                </h2>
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

        <!-- PAGE CONTENT -->
        <div class="page-content">
            @yield('content')
        </div>

        <!-- FOOTER -->
        <footer>
            © 2026 ThreatLens. Digital Security Analysis Platform.
        </footer>

    </main>

</div>

<!-- PAGE JAVASCRIPT -->
@yield('scripts')

</body>
</html>
