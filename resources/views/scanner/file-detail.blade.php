@extends('layouts.threatlens')

@section('title', 'File Scan Detail | ThreatLens')
@section('breadcrumb', 'File Scanner / Scan Detail')
@section('page-heading', 'File Analysis Detail')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/file-detail.css') }}">
@endsection

@section('content')

<!-- PAGE HEADER -->
<section class="fd-header">
    <div>
        <span class="fd-eyebrow">FILE SECURITY / SCAN DETAIL</span>
        <h1>File Scan Detail</h1>
        <p>Detailed security analysis and threat intelligence for this file.</p>
    </div>

    <div class="fd-actions">
        <a href="{{ route('file-scanner.history') }}" class="fd-btn secondary">
            ← Back to History
        </a>

        <a href="{{ route('file-scanner.index') }}" class="fd-btn">
            + Scan New File
        </a>
    </div>
</section>

<!-- FILE INFORMATION -->
<section class="fd-panel">

    <div class="fd-section-heading">
        <div>
            <span class="fd-eyebrow">TARGET INFORMATION</span>
            <h2>File Information</h2>
            <p>General information about the analyzed file.</p>
        </div>

        <span class="fd-status {{ strtolower($scan->status) }}">
            {{ strtoupper($scan->status) }}
        </span>
    </div>

    <div class="fd-info-grid">

        <div class="fd-info-item">
            <span>FILE NAME</span>
            <strong>{{ $scan->file_name }}</strong>
        </div>

        <div class="fd-info-item">
            <span>FILE SIZE</span>
            <strong>
                {{ number_format($scan->file_size / 1024, 2) }} KB
            </strong>
        </div>

        <div class="fd-info-item">
            <span>MIME TYPE</span>
            <strong>{{ $scan->mime_type ?? 'Unknown' }}</strong>
        </div>

        <div class="fd-info-item">
            <span>SCAN STATUS</span>
            <strong>{{ ucfirst(str_replace('_', ' ', $scan->status)) }}</strong>
        </div>

        <div class="fd-info-item">
            <span>RISK LEVEL</span>

            @if ($scan->risk_level)
                <strong>
                    <span class="fd-risk {{ strtolower($scan->risk_level) }}">
                        {{ strtoupper($scan->risk_level) }}
                    </span>
                </strong>
            @else
                <strong class="fd-muted">Not available</strong>
            @endif
        </div>

        <div class="fd-info-item">
            <span>SCAN DATE</span>
            <strong>{{ $scan->created_at->format('d F Y, H:i:s') }}</strong>
        </div>

        <div class="fd-info-item">
            <span>LAST UPDATED</span>
            <strong>{{ $scan->updated_at->format('d F Y, H:i:s') }}</strong>
        </div>

        <div class="fd-info-item">
            <span>ANALYSIS ID</span>
            <strong>{{ $scan->analysis_id ?? 'Not available' }}</strong>
        </div>

    </div>

    @if ($scan->error_message)
        <div class="fd-error">
            <strong>Analysis Information</strong>
            <p>{{ $scan->error_message }}</p>
        </div>
    @endif

</section>

<!-- SHA256 INFORMATION -->
<section class="fd-panel">

    <div class="fd-section-heading">
        <div>
            <span class="fd-eyebrow">FILE IDENTIFICATION</span>
            <h2>SHA-256 Hash</h2>
            <p>Unique cryptographic fingerprint of the uploaded file.</p>
        </div>
    </div>

    <div class="fd-hash">
        {{ $scan->file_hash ?? 'Hash not available' }}
    </div>

</section>

<!-- VIRUSTOTAL STATISTICS -->
<section class="fd-section">

    <div class="fd-section-heading">
        <div>
            <span class="fd-eyebrow">THREAT DETECTION</span>
            <h2>VirusTotal Analysis Statistics</h2>
            <p>Distribution of security engine analysis results.</p>
        </div>
    </div>

    <div class="fd-stats-grid">

        <div class="fd-stat malicious">
            <span>MALICIOUS DETECTIONS</span>
            <strong>{{ $scan->malicious }}</strong>
        </div>

        <div class="fd-stat suspicious">
            <span>SUSPICIOUS DETECTIONS</span>
            <strong>{{ $scan->suspicious }}</strong>
        </div>

        <div class="fd-stat harmless">
            <span>HARMLESS DETECTIONS</span>
            <strong>{{ $scan->harmless }}</strong>
        </div>

        <div class="fd-stat undetected">
            <span>UNDETECTED RESULTS</span>
            <strong>{{ $scan->undetected }}</strong>
        </div>

    </div>

</section>

<!-- SECURITY NOTICE -->
<div class="fd-notice">
    Note: A low-risk result does not guarantee that a file is completely safe.
    Detection results depend on available VirusTotal security engines.
    Undetected results do not mean the file is guaranteed harmless.
</div>

<!-- BOTTOM ACTIONS -->
<div class="fd-bottom-actions">
    <a href="{{ route('file-scanner.history') }}" class="fd-btn secondary">
        ← Back to History
    </a>

    <a href="{{ route('file-scanner.index') }}" class="fd-btn">
        Analyze New File
    </a>
</div>

@endsection
