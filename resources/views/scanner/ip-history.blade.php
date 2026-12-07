@extends('layouts.threatlens')

@section('title', 'IP Scan History - ThreatLens')
@section('breadcrumb', 'IP Scan History')
@section('page-heading', 'IP Scan History')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/ip-history.css') }}">
@endsection

@section('content')

<div class="ip-history-page">

    <!-- PAGE HEADER -->
    <section class="ip-history-header">

        <div>
            <span class="ip-history-eyebrow">THREAT INTELLIGENCE / SCAN RECORDS</span>
            <h1>IP Scan History</h1>
            <p>
                Review previous IP security scans, detection statistics,
                and risk classifications.
            </p>
        </div>

        <a href="{{ route('ip-scanner.index') }}" class="ip-history-back-btn">
            ← IP SCANNER
        </a>

    </section>


    <!-- SUMMARY -->
    <section class="ip-history-summary">

        <div class="ip-history-summary-card">
            <span>TOTAL RECORDS</span>
            <strong>{{ $scans->total() }}</strong>
            <small>Matching scan records</small>
        </div>

        <div class="ip-history-summary-card">
            <span>ACTIVE FILTERS</span>
            <strong>
                {{ collect($filters ?? [])->filter(fn ($value) => filled($value))->count() }}
            </strong>
            <small>Applied search and filters</small>
        </div>

        <div class="ip-history-summary-card">
            <span>RESULTS PER PAGE</span>
            <strong>{{ $scans->count() }}</strong>
            <small>Records displayed</small>
        </div>

    </section>


    <!-- FILTER PANEL -->
    <section class="ip-history-filter-panel">

        <div class="ip-history-filter-heading">
            <div>
                <span class="ip-history-eyebrow">RECORD MANAGEMENT</span>
                <h2>Search & Filter Records</h2>
            </div>
        </div>

        <form
            method="GET"
            action="{{ route('ip-scanner.history') }}"
            class="ip-history-filter-form"
        >

            <div class="ip-history-search-field">
                <label for="ipHistorySearch">SEARCH IP ADDRESS</label>

                <input
                    type="text"
                    id="ipHistorySearch"
                    name="q"
                    value="{{ $filters['q'] ?? '' }}"
                    placeholder="Search IP address..."
                >
            </div>

            <div class="ip-history-select-field">
                <label for="ipHistoryStatus">SCAN STATUS</label>

                <select id="ipHistoryStatus" name="status">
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

            <div class="ip-history-select-field">
                <label for="ipHistoryRisk">RISK LEVEL</label>

                <select id="ipHistoryRisk" name="risk">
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

            <div class="ip-history-filter-actions">

                <button type="submit" class="ip-history-filter-btn">
                    ⌕ APPLY FILTER
                </button>

                <a
                    href="{{ route('ip-scanner.history') }}"
                    class="ip-history-reset-btn"
                >
                    RESET
                </a>

            </div>

        </form>

    </section>


    <!-- HISTORY TABLE -->
    <section class="ip-history-table-panel">

        <div class="ip-history-table-heading">

            <div>
                <span class="ip-history-eyebrow">SCAN DATABASE</span>
                <h2>IP Security Records</h2>
                <p>Historical IP address analysis activity.</p>
            </div>

            <span class="ip-history-record-count">
                {{ $scans->total() }} RECORDS
            </span>

        </div>


        <div class="ip-history-table-wrapper">

            <table class="ip-history-table">

                <thead>
                    <tr>
                        <th>IP ADDRESS</th>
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

                            <td class="ip-history-address-cell">
                                <a href="{{ route('ip-scanner.detail', $scan->id) }}">
                                    {{ $scan->ip_address }}
                                </a>
                            </td>

                            <td class="ip-history-date-cell">
                                {{ $scan->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <span class="ip-history-status {{ $scan->status === 'completed' ? 'completed' : 'failed' }}">
                                    {{ ucfirst($scan->status) }}
                                </span>
                            </td>

                            <td>
                                <span class="ip-history-risk {{ $scan->risk_level ?? 'unknown' }}">
                                    {{ strtoupper($scan->risk_level ?? '-') }}
                                </span>
                            </td>

                            <td class="ip-history-number malicious-number">
                                {{ $scan->malicious }}
                            </td>

                            <td class="ip-history-number suspicious-number">
                                {{ $scan->suspicious }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="ip-history-empty">
                                <div class="ip-history-empty-icon">⌕</div>
                                <strong>No IP scan records found</strong>
                                <p>
                                    Tidak ada riwayat yang sesuai dengan pencarian atau filter.
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        <!-- PAGINATION -->
        <div class="ip-history-pagination">
            {{ $scans->appends(request()->query())->links() }}
        </div>

    </section>


    <!-- FOOTNOTE -->
    <div class="ip-history-footer-note">
        <span>ⓘ</span>
        <p>
            Historical IP scan results represent VirusTotal detection data
            available at the time of analysis.
        </p>
    </div>

</div>

@endsection
