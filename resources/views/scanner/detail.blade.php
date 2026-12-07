@extends('layouts.threatlens')

@section('title', 'URL Scan Detail - ThreatLens')
@section('breadcrumb', 'URL Scan Detail')
@section('page-heading', 'URL Analysis Detail')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/url-detail.css') }}">
@endsection

@section('content')

<div class="url-detail-page">

    <!-- PAGE HEADER -->
    <section class="url-detail-header">

        <div>
            <span class="detail-eyebrow">THREAT INTELLIGENCE / ANALYSIS RECORD</span>
            <h1>URL Scan Detail</h1>
            <p>
                Complete security analysis information and detection statistics
                for the selected URL.
            </p>
        </div>

        <a href="{{ route('url-scanner.history') }}" class="detail-back-btn">
            ← SCAN HISTORY
        </a>

    </section>


    <!-- ANALYSIS STATUS -->
    <section class="detail-status-panel">

        <div class="detail-status-icon">◎</div>

        <div class="detail-status-content">
            <span class="detail-eyebrow">SCAN RECORD</span>
            <h2>URL Security Assessment</h2>
            <p>
                Analysis record created on
                {{ $scan->created_at->format('d F Y, H:i') }}
            </p>
        </div>

        <span class="detail-status-badge {{ $scan->status === 'completed' ? 'completed' : 'failed' }}">
            {{ strtoupper($scan->status) }}
        </span>

    </section>


    <!-- TARGET INFORMATION -->
    <section class="detail-section">

        <div class="detail-section-heading">
            <div>
                <span class="detail-eyebrow">TARGET INFORMATION</span>
                <h2>URL Analysis Information</h2>
                <p>Details of the submitted website address.</p>
            </div>
        </div>


        <div class="detail-information-panel">

            <div class="detail-information-item full-width">
                <span>SCANNED URL</span>
                <strong class="detail-url-value">{{ $scan->url }}</strong>
            </div>

            <div class="detail-information-grid">

                <div class="detail-information-item">
                    <span>SCAN DATE</span>
                    <strong>{{ $scan->created_at->format('d/m/Y H:i:s') }}</strong>
                </div>

                <div class="detail-information-item">
                    <span>SCAN STATUS</span>
                    <strong>{{ ucfirst($scan->status) }}</strong>
                </div>

                <div class="detail-information-item">
                    <span>RISK CLASSIFICATION</span>

                    <strong>
                        <span class="detail-risk-badge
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

                <div class="detail-information-item">
                    <span>SCAN RECORD ID</span>
                    <strong>#{{ $scan->id }}</strong>
                </div>

            </div>

        </div>

    </section>


    <!-- DETECTION STATISTICS -->
    <section class="detail-section">

        <div class="detail-section-heading">
            <div>
                <span class="detail-eyebrow">THREAT DETECTION</span>
                <h2>Security Engine Statistics</h2>
                <p>
                    Distribution of VirusTotal security engine detection results.
                </p>
            </div>
        </div>


        <div class="detail-stat-grid">

            <div class="detail-stat-card malicious">
                <span>MALICIOUS DETECTIONS</span>
                <strong>{{ $scan->malicious }}</strong>
                <small>Malicious engines</small>
            </div>

            <div class="detail-stat-card suspicious">
                <span>SUSPICIOUS DETECTIONS</span>
                <strong>{{ $scan->suspicious }}</strong>
                <small>Suspicious engines</small>
            </div>

            <div class="detail-stat-card harmless">
                <span>HARMLESS DETECTIONS</span>
                <strong>{{ $scan->harmless }}</strong>
                <small>Harmless engines</small>
            </div>

            <div class="detail-stat-card undetected">
                <span>UNDETECTED RESULTS</span>
                <strong>{{ $scan->undetected }}</strong>
                <small>Undetected engines</small>
            </div>

        </div>

    </section>


    <!-- SECURITY INTERPRETATION -->
    <section class="detail-note-panel">

        <span>ⓘ</span>

        <p>
            Detection results represent the security engine findings available
            at the time of scanning. A low-risk classification does not guarantee
            that the URL is completely safe.
        </p>

    </section>


    <!-- FOOTER ACTION -->
    <div class="detail-footer-actions">

        <a href="{{ route('url-scanner.history') }}" class="detail-secondary-btn">
            ← BACK TO SCAN HISTORY
        </a>

        <a href="{{ route('url-scanner.index') }}" class="detail-primary-btn">
            ↗ SCAN ANOTHER URL
        </a>

    </div>

</div>

@endsection
