@extends('layouts.threatlens')

@section('title', 'Domain Scan Detail | ThreatLens')
@section('breadcrumb', 'Domain Analyzer / Scan Detail')
@section('page-heading', 'Domain Analysis Detail')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/domain.css') }}">
@endsection

@section('content')

<!-- PAGE HEADER -->
<section class="domain-header">
    <div class="domain-heading">
        <span class="domain-eyebrow">THREAT INTELLIGENCE / SCAN DETAIL</span>
        <h1>Domain Scan Detail</h1>
        <p>
            Detailed security analysis, threat intelligence,
            and DNS information for this domain.
        </p>
    </div>

    <div class="domain-header-actions">
        <a href="{{ route('domain-scanner.history') }}"
           class="domain-btn secondary">
            ← Back to History
        </a>

        <a href="{{ route('domain-scanner.index') }}"
           class="domain-btn">
            + Analyze New Domain
        </a>
    </div>
</section>

<!-- DOMAIN INFORMATION -->
<section class="domain-detail-panel">
    <div class="domain-section-title">
        <div>
            <span class="domain-eyebrow">TARGET INFORMATION</span>
            <h2>Domain Information</h2>
            <p>General information about the analyzed domain.</p>
        </div>

        <span class="domain-status {{ strtolower($scan->status) }}">
            {{ strtoupper($scan->status) }}
        </span>
    </div>

    <div class="domain-detail-grid">

        <div class="domain-detail-item">
            <span>DOMAIN NAME</span>
            <strong>{{ $scan->domain }}</strong>
        </div>

        <div class="domain-detail-item">
            <span>IP ADDRESS</span>
            <strong>{{ $scan->ip_address ?? 'Not found' }}</strong>
        </div>

        <div class="domain-detail-item">
            <span>SCAN STATUS</span>
            <strong>{{ ucfirst($scan->status) }}</strong>
        </div>

        <div class="domain-detail-item">
            <span>RISK LEVEL</span>

            @if ($scan->risk_level)
                <strong>
                    <span class="domain-risk {{ strtolower($scan->risk_level) }}">
                        {{ strtoupper($scan->risk_level) }}
                    </span>
                </strong>
            @else
                <strong>-</strong>
            @endif
        </div>

        <div class="domain-detail-item">
            <span>SCAN DATE</span>
            <strong>{{ $scan->created_at->format('d F Y, H:i:s') }}</strong>
        </div>

        <div class="domain-detail-item">
            <span>LAST UPDATED</span>
            <strong>{{ $scan->updated_at->format('d F Y, H:i:s') }}</strong>
        </div>

    </div>

    @if ($scan->error_message)
        <div class="domain-message error">
            Error: {{ $scan->error_message }}
        </div>
    @endif
</section>

<!-- VIRUSTOTAL STATISTICS -->
<section class="domain-section">

    <div class="domain-section-title">
        <div>
            <span class="domain-eyebrow">THREAT DETECTION</span>
            <h2>VirusTotal Analysis Statistics</h2>
            <p>Security engine detection results for this domain.</p>
        </div>
    </div>

    <div class="domain-stats-grid">

        <div class="domain-stat-card malicious">
            <span>MALICIOUS DETECTIONS</span>
            <strong>{{ $scan->malicious }}</strong>
        </div>

        <div class="domain-stat-card suspicious">
            <span>SUSPICIOUS DETECTIONS</span>
            <strong>{{ $scan->suspicious }}</strong>
        </div>

        <div class="domain-stat-card harmless">
            <span>HARMLESS DETECTIONS</span>
            <strong>{{ $scan->harmless }}</strong>
        </div>

        <div class="domain-stat-card undetected">
            <span>UNDETECTED RESULTS</span>
            <strong>{{ $scan->undetected }}</strong>
        </div>

    </div>

</section>

<!-- DNS RECORDS -->
<section class="domain-section">

    <div class="domain-section-title">
        <div>
            <span class="domain-eyebrow">DNS INTELLIGENCE</span>
            <h2>DNS Records</h2>
            <p>DNS infrastructure information retrieved during analysis.</p>
        </div>
    </div>

    <div class="domain-table-wrapper">
        <table class="domain-table">
            <thead>
                <tr>
                    <th>RECORD TYPE</th>
                    <th>RECORD INFORMATION</th>
                </tr>
            </thead>

            <tbody>
                @if (!empty($scan->dns_records))
                    @foreach ($scan->dns_records as $record)
                        <tr>
                            <td>
                                <strong>
                                    {{ $record['type'] ?? '-' }}
                                </strong>
                            </td>

                            <td>
                                <div class="domain-dns-value">
                                    {{ collect($record)
                                        ->except(['type', 'host'])
                                        ->map(fn ($value, $key) =>
                                            $key . ': ' .
                                            (is_array($value)
                                                ? json_encode($value)
                                                : $value)
                                        )
                                        ->implode(' | ')
                                    }}
                                </div>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="2" class="empty-data">
                            No DNS records available for this domain.
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

</section>

<!-- SECURITY NOTICE -->
<div style="margin-top: 22px;">
    <p style="font-size: 10px; color: #89999c; line-height: 1.8;">
        Note: A low-risk result does not guarantee that a domain is completely safe.
        Detection results depend on available security engines and DNS information.
    </p>
</div>

@endsection
