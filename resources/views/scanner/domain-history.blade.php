@extends('layouts.threatlens')

@section('title', 'Domain Scan History | ThreatLens')
@section('breadcrumb', 'Domain Analyzer / History')
@section('page-heading', 'Domain Scan History')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/domain-history.css') }}">
@endsection

@section('content')
<div class="domain-history-page">

    <div class="dh-header">
        <div>
            <span class="dh-eyebrow">SCAN MANAGEMENT</span>
            <h1>Domain Scan History</h1>
            <p>View and manage your previous domain security analysis results.</p>
        </div>

        <a href="{{ route('domain-scanner.index') }}" class="dh-primary-btn">
            <span>+</span> Analyze New Domain
        </a>
    </div>

    <div class="dh-table-card">

        <div class="dh-card-header">
            <div>
                <h3>Analysis Records</h3>
                <p>List of previously analyzed domains</p>
            </div>

            <div class="dh-total">
                {{ $scans->total() }} Records
            </div>
        </div>

        <div class="dh-table-wrapper">
            <table class="dh-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Domain</th>
                        <th>IP Address</th>
                        <th>Malicious</th>
                        <th>Risk Level</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($scans as $index => $scan)
                        <tr>
                            <td class="dh-number">
                                {{ $scans->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="dh-domain">
                                    {{ $scan->domain }}
                                </span>
                            </td>

                            <td class="dh-ip">
                                {{ $scan->ip_address ?? '-' }}
                            </td>

                            <td>
                                <span class="dh-malicious">
                                    {{ $scan->malicious }}
                                </span>
                            </td>

                            <td>
                                @if ($scan->risk_level)
                                    <span class="dh-risk {{ strtolower($scan->risk_level) }}">
                                        {{ strtoupper($scan->risk_level) }}
                                    </span>
                                @else
                                    <span class="dh-muted">-</span>
                                @endif
                            </td>

                            <td>
                                <span class="dh-status {{ strtolower($scan->status) }}">
                                    {{ ucfirst($scan->status) }}
                                </span>
                            </td>

                            <td class="dh-date">
                                {{ $scan->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td>
                                <a href="{{ route('domain-scanner.detail', $scan->id) }}"
                                   class="dh-detail-link">
                                    View Detail <span>→</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="dh-empty">
                                <div class="dh-empty-icon">⌕</div>
                                <strong>No Domain Scan History</strong>
                                <p>Your previous domain scans will appear here.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($scans->hasPages())
            <div class="dh-pagination">
                {{ $scans->links() }}
            </div>
        @endif

    </div>
</div>
@endsection
