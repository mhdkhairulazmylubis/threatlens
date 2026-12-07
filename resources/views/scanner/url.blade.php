@extends('layouts.threatlens')

@section('title', 'URL Scanner - ThreatLens')
@section('breadcrumb', 'URL Scanner')
@section('page-heading', 'URL Security Analysis')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/url-scanner.css') }}">
@endsection

@section('content')

<div class="url-page">

    <!-- PAGE HEADER -->
    <section class="url-header">

        <div class="url-heading">
            <span class="url-eyebrow">
                THREAT INTELLIGENCE / URL ANALYSIS
            </span>

            <h1>URL Security Scanner</h1>

            <p>
                Inspect website addresses and identify phishing,
                malicious URLs, and potential security threats.
            </p>
        </div>

        <div class="url-header-actions">
            <a href="{{ route('url-scanner.history') }}" class="url-btn-secondary">
                ◷ Scan History
            </a>
        </div>

    </section>


    <!-- SCANNER PANEL -->
    <section class="url-scanner-panel">

        <div class="url-panel-heading">

            <div class="url-panel-icon">
                ↗
            </div>

            <div>
                <h3>URL Intelligence Scanner</h3>
                <p>
                    Submit a website URL for security reputation analysis.
                </p>
            </div>

        </div>


        <form id="scanForm">

            @csrf

            <label for="url" class="url-label">
                TARGET URL
            </label>

            <div class="url-input-group">

                <input
                    type="url"
                    id="url"
                    name="url"
                    class="url-input"
                    placeholder="https://example.com"
                    required
                >

                <button
                    type="submit"
                    id="scanButton"
                    class="url-submit"
                >
                    ↗ SCAN URL
                </button>

            </div>

            <p class="url-hint">
                Enter the complete website address, including https:// or http://.
            </p>

        </form>


        <!-- SCAN MESSAGE -->
        <div id="scanMessage" class="url-message" hidden></div>


        <!-- SECURITY NOTICE -->
        <div class="url-notice">
            <span>ⓘ</span>

            <p>
                URLs submitted for analysis are shared with VirusTotal.
                Avoid submitting private URLs or addresses containing sensitive tokens.
            </p>
        </div>

    </section>


    <!-- ANALYSIS RESULT -->
    <section id="resultCard" class="url-result" style="display: none;">

        <div class="url-section-heading">

            <div>
                <span class="url-eyebrow">
                    SCAN INTELLIGENCE
                </span>

                <h2>URL Analysis Overview</h2>

                <p>
                    Security detection results from VirusTotal.
                </p>
            </div>

        </div>


        <!-- TARGET INFORMATION -->
        <div class="url-result-panel">

            <div class="url-result-heading">
                <h3>Target Information</h3>
                <span class="url-live-indicator">● ANALYSIS COMPLETED</span>
            </div>


            <div class="url-target-grid">

                <div class="url-target-item">
                    <span>SCANNED URL</span>
                    <strong id="resultUrl">-</strong>
                </div>

                <div class="url-target-item">
                    <span>SECURITY ASSESSMENT</span>
                    <strong id="resultTitle">Analysis Results</strong>
                </div>

            </div>


            <!-- RISK CLASSIFICATION -->
            <div class="url-risk-wrapper">

                <span class="url-eyebrow">
                    RISK CLASSIFICATION
                </span>

                <div id="riskLevel" class="url-risk">
                </div>

            </div>

        </div>


        <!-- DETECTION STATISTICS -->
        <div class="url-section">

            <div class="url-section-heading">

                <div>
                    <span class="url-eyebrow">
                        THREAT DETECTION
                    </span>

                    <h2>Security Engine Statistics</h2>

                    <p>
                        Distribution of URL reputation analysis results.
                    </p>
                </div>

            </div>


            <div class="url-stats">

                <div class="url-stat malicious">
                    <span>MALICIOUS DETECTIONS</span>
                    <strong id="malicious">0</strong>
                    <small>Malicious engines</small>
                </div>

                <div class="url-stat suspicious">
                    <span>SUSPICIOUS DETECTIONS</span>
                    <strong id="suspicious">0</strong>
                    <small>Suspicious engines</small>
                </div>

                <div class="url-stat harmless">
                    <span>HARMLESS DETECTIONS</span>
                    <strong id="harmless">0</strong>
                    <small>Harmless engines</small>
                </div>

                <div class="url-stat undetected">
                    <span>UNDETECTED RESULTS</span>
                    <strong id="undetected">0</strong>
                    <small>Undetected engines</small>
                </div>

            </div>

        </div>


        <!-- ANALYSIS DISCLAIMER -->
        <div class="url-disclaimer">
            <span>ⓘ</span>

            <p>
                A low-risk result does not guarantee that a URL is completely safe.
                Detection results depend on available security engines.
            </p>
        </div>

    </section>


    <!-- SCANNER CAPABILITIES -->
    <section class="url-section">

        <div class="url-section-heading">

            <div>
                <span class="url-eyebrow">
                    SECURITY OPERATIONS
                </span>

                <h2>Inspection Capabilities</h2>

                <p>
                    Core capabilities of the URL security scanner.
                </p>
            </div>

        </div>


        <div class="url-capabilities">

            <div class="url-capability-card">

                <span>01 / URL INSPECTION</span>

                <h3>Website Address Analysis</h3>

                <p>
                    Inspect submitted URLs for potential security threats.
                </p>

            </div>


            <div class="url-capability-card">

                <span>02 / THREAT INTELLIGENCE</span>

                <h3>Reputation Analysis</h3>

                <p>
                    Retrieve URL reputation data through VirusTotal.
                </p>

            </div>


            <div class="url-capability-card">

                <span>03 / RISK ASSESSMENT</span>

                <h3>Threat Classification</h3>

                <p>
                    Evaluate malicious and suspicious detection results.
                </p>

            </div>

        </div>

    </section>

</div>

@endsection


@section('scripts')

<script>
    window.scannerConfig = {
        scanUrl: "{{ route('url-scanner.scan') }}",
        resultUrl: "{{ url('/url-scanner') }}",
        csrfToken: "{{ csrf_token() }}"
    };
</script>

<script src="{{ asset('js/scanner.js') }}"></script>

@endsection
