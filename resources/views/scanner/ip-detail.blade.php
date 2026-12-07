@extends('layouts.threatlens')

@section('title', 'IP Scan Detail - ThreatLens')
@section('breadcrumb', 'IP Scan Detail')
@section('page-heading', 'IP Analysis Detail')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/ip-detail.css') }}">
@endsection

@section('content')

<div class="ip-detail-page">

    <!-- PAGE HEADER -->
    <section class="ip-detail-header">

        <div>
            <span class="ip-detail-eyebrow">THREAT INTELLIGENCE / ANALYSIS RECORD</span>
            <h1>IP Scan Detail</h1>
            <p>
                Complete security analysis information and detection statistics
                for the selected IP address.
            </p>
        </div>

        <a href="{{ route('ip-scanner.history') }}" class="ip-detail-back-btn">
            ← SCAN HISTORY
        </a>

    </section>


    <!-- ANALYSIS STATUS -->
    <section class="ip-detail-status-panel">

        <div class="ip-detail-status-icon">⌘</div>

        <div class="ip-detail-status-content">
            <span class="ip-detail-eyebrow">SCAN RECORD</span>
            <h2>IP Security Assessment</h2>
            <p>
                Analysis record created on
                {{ $scan->created_at->format('d F Y, H:i') }}
            </p>
        </div>

        <span class="ip-detail-status-badge {{ $scan->status === 'completed' ? 'completed' : 'failed' }}">
            {{ strtoupper($scan->status) }}
        </span>

    </section>


    <!-- TARGET INFORMATION -->
    <section class="ip-detail-section">

        <div class="ip-detail-section-heading">
            <div>
                <span class="ip-detail-eyebrow">TARGET INFORMATION</span>
                <h2>IP Analysis Information</h2>
                <p>Details of the submitted public IP address.</p>
            </div>
        </div>


        <div class="ip-detail-information-panel">

            <div class="ip-detail-information-item full-width">
                <span>SCANNED IP ADDRESS</span>
                <strong class="ip-detail-address">{{ $scan->ip_address }}</strong>
            </div>

            <div class="ip-detail-information-grid">

                <div class="ip-detail-information-item">
                    <span>SCAN DATE</span>
                    <strong>{{ $scan->created_at->format('d/m/Y H:i:s') }}</strong>
                </div>

                <div class="ip-detail-information-item">
                    <span>SCAN STATUS</span>
                    <strong>{{ ucfirst($scan->status) }}</strong>
                </div>

                <div class="ip-detail-information-item">
                    <span>RISK CLASSIFICATION</span>

                    <strong>
                        <span class="ip-detail-risk-badge
                            @if($scan->risk_level === 'high') risk-high
                            @elseif($scan->risk_level === 'medium') risk-medium
                            @elseif($scan->risk_level === 'low') risk-low
                            @else risk-unknown
                            @endif
                        ">
                            {{ strtoupper($scan->risk_level ?? 'UNKNOWN') }}
                        </span>
                    </strong>
                </div>

                <div class="ip-detail-information-item">
                    <span>SCAN RECORD ID</span>
                    <strong>#{{ $scan->id }}</strong>
                </div>

            </div>

        </div>

    </section>


    <!-- DETECTION STATISTICS -->
    <section class="ip-detail-section">

        <div class="ip-detail-section-heading">
            <div>
                <span class="ip-detail-eyebrow">THREAT DETECTION</span>
                <h2>Security Engine Statistics</h2>
                <p>
                    Distribution of VirusTotal security engine detection results.
                </p>
            </div>
        </div>


        <div class="ip-detail-stat-grid">

            <div class="ip-detail-stat-card malicious">
                <span>MALICIOUS DETECTIONS</span>
                <strong>{{ $scan->malicious }}</strong>
                <small>Malicious engines</small>
            </div>

            <div class="ip-detail-stat-card suspicious">
                <span>SUSPICIOUS DETECTIONS</span>
                <strong>{{ $scan->suspicious }}</strong>
                <small>Suspicious engines</small>
            </div>

            <div class="ip-detail-stat-card harmless">
                <span>HARMLESS DETECTIONS</span>
                <strong>{{ $scan->harmless }}</strong>
                <small>Harmless engines</small>
            </div>

            <div class="ip-detail-stat-card undetected">
                <span>UNDETECTED RESULTS</span>
                <strong>{{ $scan->undetected }}</strong>
                <small>Undetected engines</small>
            </div>

        </div>

    </section>


    <!-- ANALYSIS ERROR -->
    @if($scan->error_message)

        <section class="ip-detail-error-panel">

            <div class="ip-detail-error-heading">
                <span>⚠</span>
                <h3>Analysis Error</h3>
            </div>

            <p>{{ $scan->error_message }}</p>

        </section>

    @endif


    <!-- SECURITY NOTE -->
    <section class="ip-detail-note-panel">
        <span>ⓘ</span>
        <p>
            Detection results represent the security engine findings available
            at the time of scanning. A low-risk classification does not guarantee
            that an IP address is completely safe.
        </p>
    </section>


    <!-- FOOTER ACTIONS -->
    <div class="ip-detail-footer-actions">

        <a href="{{ route('ip-scanner.history') }}" class="ip-detail-secondary-btn">
            ← BACK TO IP HISTORY
        </a>

        <a href="{{ route('ip-scanner.index') }}" class="ip-detail-primary-btn">
            ⌘ ANALYZE ANOTHER IP
        </a>

    </div>

</div>

@endsection
