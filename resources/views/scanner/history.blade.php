@extends('layouts.threatlens')

@section('title', 'URL Scan History - ThreatLens')
@section('breadcrumb', 'URL Scan History')
@section('page-heading', 'URL Scan History')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/url-history.css') }}">
@endsection

@section('content')

<div class="url-history-page">

    <!-- PAGE HEADER -->
    <section class="history-header">

        <div>
            <span class="history-eyebrow">THREAT INTELLIGENCE / SCAN RECORDS</span>
            <h1>URL Scan History</h1>
            <p>
                Review previous URL security scans, detection statistics,
                and risk classifications.
            </p>
        </div>

        <a href="{{ route('url-scanner.index') }}" class="history-back-btn">
            ← URL Scanner
        </a>

    </section>


    <!-- SUMMARY -->
    <section class="history-summary">

        <div class="history-summary-card">
            <span>TOTAL RECORDS</span>
            <strong>{{ $scans->total() }}</strong>
            <small>Matching scan records</small>
        </div>

        <div class="history-summary-card">
            <span>ACTIVE FILTERS</span>
            <strong>
                {{ collect($filters ?? [])->filter(fn ($value) => filled($value))->count() }}
            </strong>
            <small>Applied search and filters</small>
        </div>

        <div class="history-summary-card">
            <span>RESULTS PER PAGE</span>
            <strong>{{ $scans->count() }}</strong>
            <small>Records displayed</small>
        </div>

    </section>


    <!-- FILTER PANEL -->
    <section class="history-filter-panel">

        <div class="history-filter-heading">
            <div>
                <span class="history-eyebrow">RECORD MANAGEMENT</span>
                <h2>Search & Filter Records</h2>
            </div>
        </div>

        <form
            method="GET"
            action="{{ route('url-scanner.history') }}"
            class="history-filter-form"
        >

            <div class="history-search-field">
                <label for="historySearch">SEARCH URL</label>

                <input
                    type="text"
                    id="historySearch"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Search URL..."
                >
            </div>

            <div class="history-select-field">
                <label for="historyStatus">SCAN STATUS</label>

                <select id="historyStatus" name="status">
                    <option value="">All Status</option>

                    <option
                        value="completed"
                        @selected(($filters['status'] ?? '') === 'completed')
                    >
                        Completed
                    </option>

                    <option
                        value="failed"
                        @selected(($filters['status'] ?? '') === 'failed')
                    >
                        Failed
                    </option>
                </select>
            </div>

            <div class="history-select-field">
                <label for="historyRisk">RISK LEVEL</label>

                <select id="historyRisk" name="risk">
                    <option value="">All Risk Levels</option>

                    <option
                        value="low"
                        @selected(($filters['risk'] ?? '') === 'low')
                    >
                        Low
                    </option>

                    <option
                        value="medium"
                        @selected(($filters['risk'] ?? '') === 'medium')
                    >
                        Medium
                    </option>

                    <option
                        value="high"
                        @selected(($filters['risk'] ?? '') === 'high')
                    >
                        High
                    </option>
                </select>
            </div>

            <div class="history-filter-actions">
                <button type="submit" class="history-filter-btn">
                    ⌕ APPLY FILTER
                </button>

                <a
                    href="{{ route('url-scanner.history') }}"
                    class="history-reset-btn"
                >
                    RESET
                </a>
            </div>

        </form>

    </section>


    <!-- HISTORY TABLE -->
    <section class="history-table-panel">

        <div class="history-table-heading">
            <div>
                <span class="history-eyebrow">SCAN DATABASE</span>
                <h2>URL Security Records</h2>
                <p>Historical URL analysis activity.</p>
            </div>

            <span class="history-record-count">
                {{ $scans->total() }} RECORDS
            </span>
        </div>


        <div class="history-table-wrapper">

            <table class="history-table">

                <thead>
                    <tr>
                        <th>TARGET URL</th>
                        <th>DATE & TIME</th>
                        <th>STATUS</th>
                        <th>RISK LEVEL</th>
                        <th>MALICIOUS</th>
                        <th>SUSPICIOUS</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($scans as $scan)

                        <tr>

                            <td class="history-url-cell">
                                <a href="{{ route('url-scanner.detail', $scan->id) }}">
                                    {{ $scan->url }}
                                </a>
                            </td>

                            <td class="history-date-cell">
                                {{ $scan->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <span class="history-status {{ $scan->status === 'completed' ? 'completed' : 'failed' }}">
                                    {{ ucfirst($scan->status) }}
                                </span>
                            </td>

                            <td>
                                <span class="history-risk {{ $scan->risk_level ?? 'unknown' }}">
                                    {{ strtoupper($scan->risk_level ?? '-') }}
                                </span>
                            </td>

                            <td class="history-number malicious-number">
                                {{ $scan->malicious }}
                            </td>

                            <td class="history-number suspicious-number">
                                {{ $scan->suspicious }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="history-empty">
                                <div class="history-empty-icon">⌕</div>
                                <strong>No scan records found</strong>
                                <p>
                                    Belum ada riwayat yang sesuai dengan pencarian atau filter.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->
        <div class="history-pagination">
            {{ $scans->appends(request()->query())->links() }}
        </div>

    </section>


    <!-- FOOTNOTE -->
    <div class="history-footer-note">
        <span>ⓘ</span>
        <p>
            Historical scan results are based on VirusTotal detection data
            available at the time of analysis.
        </p>
    </div>

</div>

@endsection
