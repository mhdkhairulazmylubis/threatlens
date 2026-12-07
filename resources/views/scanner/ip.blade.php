@extends('layouts.threatlens')

@section('title', 'IP Scanner - ThreatLens')
@section('breadcrumb', 'IP Scanner')
@section('page-heading', 'IP Security Analysis')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/ip-scanner.css') }}">
@endsection

@section('content')

<div class="ip-page">

    <!-- PAGE HEADER -->
    <section class="ip-header">

        <div>
            <span class="ip-eyebrow">THREAT INTELLIGENCE / IP ANALYSIS</span>

            <h1>IP Security Scanner</h1>

            <p>
                Analyze public IP addresses and identify malicious activity,
                suspicious behavior, and potential security threats.
            </p>
        </div>

        <div class="ip-header-actions">
            <a href="{{ route('ip-scanner.history') }}" class="ip-history-btn">
                ◷ Scan History
            </a>
        </div>

    </section>


    <!-- SCANNER PANEL -->
    <section class="ip-scanner-panel">

        <div class="ip-panel-heading">

            <div class="ip-panel-icon">
                ⌘
            </div>

            <div>
                <h3>IP Intelligence Scanner</h3>
                <p>Submit a public IP address for security reputation analysis.</p>
            </div>

        </div>


        <form id="ipScanForm">

            @csrf

            <label for="ip_address" class="ip-label">
                TARGET IP ADDRESS
            </label>

            <div class="ip-input-group">

                <input
                    type="text"
                    id="ip_address"
                    name="ip_address"
                    class="ip-input"
                    placeholder="Example: 8.8.8.8"
                    autocomplete="off"
                    required
                >

                <button
                    type="submit"
                    id="ipScanButton"
                    class="ip-submit-btn"
                >
                    ⌘ ANALYZE IP
                </button>

            </div>

            <p class="ip-hint">
                Enter a valid public IPv4 address for reputation analysis.
            </p>

        </form>


        <!-- SCAN MESSAGE -->
        <div id="ipMessage" class="ip-message" role="status" aria-live="polite"></div>


        <!-- SECURITY NOTICE -->
        <div class="ip-notice">
            <span>ⓘ</span>
            <p>
                IP reputation data is retrieved through VirusTotal.
                Private, reserved, or invalid IP addresses may not be eligible for analysis.
            </p>
        </div>

    </section>


    <!-- ANALYSIS RESULT -->
    <section id="ipResultCard" class="ip-result-panel" hidden>

        <div class="ip-section-heading">

            <div>
                <span class="ip-eyebrow">SCAN INTELLIGENCE</span>
                <h2>IP Analysis Overview</h2>
                <p>Security detection results from VirusTotal.</p>
            </div>

            <span class="ip-completed-indicator">
                ● ANALYSIS COMPLETED
            </span>

        </div>


        <!-- TARGET INFORMATION -->
        <div class="ip-target-panel">

            <h3>Target Information</h3>

            <div class="ip-target-grid">

                <div class="ip-target-item">
                    <span>SCANNED IP ADDRESS</span>
                    <strong id="resultIp">-</strong>
                </div>

                <div class="ip-target-item">
                    <span>SCAN STATUS</span>
                    <strong id="resultStatus">-</strong>
                </div>

            </div>

            <div class="ip-risk-wrapper">
                <span class="ip-eyebrow">RISK CLASSIFICATION</span>
                <strong id="resultRisk" class="ip-risk">-</strong>
            </div>

        </div>


        <!-- DETECTION STATISTICS -->
        <div class="ip-section">

            <div class="ip-section-heading">
                <div>
                    <span class="ip-eyebrow">THREAT DETECTION</span>
                    <h2>Security Engine Statistics</h2>
                    <p>Distribution of IP reputation analysis results.</p>
                </div>
            </div>


            <div class="ip-stats-grid">

                <div class="ip-stat malicious">
                    <span>MALICIOUS DETECTIONS</span>
                    <strong id="ipMalicious">0</strong>
                    <small>Malicious engines</small>
                </div>

                <div class="ip-stat suspicious">
                    <span>SUSPICIOUS DETECTIONS</span>
                    <strong id="ipSuspicious">0</strong>
                    <small>Suspicious engines</small>
                </div>

                <div class="ip-stat harmless">
                    <span>HARMLESS DETECTIONS</span>
                    <strong id="ipHarmless">0</strong>
                    <small>Harmless engines</small>
                </div>

                <div class="ip-stat undetected">
                    <span>UNDETECTED RESULTS</span>
                    <strong id="ipUndetected">0</strong>
                    <small>Undetected engines</small>
                </div>

            </div>

        </div>


        <!-- DISCLAIMER -->
        <div class="ip-disclaimer">
            <span>ⓘ</span>
            <p>
                A low-risk result does not guarantee that an IP address is completely safe.
                Detection results depend on available security engines.
            </p>
        </div>

    </section>


    <!-- SCANNER CAPABILITIES -->
    <section class="ip-section ip-capabilities-section">

        <div class="ip-section-heading">
            <div>
                <span class="ip-eyebrow">SECURITY OPERATIONS</span>
                <h2>Inspection Capabilities</h2>
                <p>Core capabilities of the IP security scanner.</p>
            </div>
        </div>


        <div class="ip-capabilities-grid">

            <div class="ip-capability-card">
                <span>01 / IP INSPECTION</span>
                <h3>Public IP Analysis</h3>
                <p>
                    Inspect public IP addresses and retrieve their security reputation.
                </p>
            </div>

            <div class="ip-capability-card">
                <span>02 / THREAT INTELLIGENCE</span>
                <h3>Reputation Monitoring</h3>
                <p>
                    Retrieve threat intelligence data through VirusTotal security engines.
                </p>
            </div>

            <div class="ip-capability-card">
                <span>03 / RISK ASSESSMENT</span>
                <h3>Threat Classification</h3>
                <p>
                    Evaluate malicious and suspicious detection results to identify potential risks.
                </p>
            </div>

        </div>

    </section>

</div>

@endsection


@section('scripts')

<script>
    const ipScanForm = document.getElementById('ipScanForm');

    ipScanForm.addEventListener('submit', async function(event) {
        event.preventDefault();

        const button = document.getElementById('ipScanButton');
        const message = document.getElementById('ipMessage');
        const resultCard = document.getElementById('ipResultCard');
        const riskElement = document.getElementById('resultRisk');

        button.disabled = true;
        button.textContent = 'ANALYZING...';

        message.textContent = 'Analyzing IP address through VirusTotal...';
        message.className = 'ip-message loading';

        resultCard.hidden = true;

        try {
            const response = await fetch(
                "{{ route('ip-scanner.scan') }}",
                {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'input[name="_token"]'
                        ).value
                    },
                    body: JSON.stringify({
                        ip_address: document.getElementById('ip_address').value.trim()
                    })
                }
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'IP analysis failed.');
            }

            const result = data.result;

            document.getElementById('resultIp').textContent = result.ip_address;
            document.getElementById('resultStatus').textContent = result.status;

            const risk = String(result.risk_level || 'unknown').toLowerCase();

            riskElement.textContent = risk.toUpperCase();
            riskElement.className = 'ip-risk ' + risk;

            document.getElementById('ipMalicious').textContent = result.malicious;
            document.getElementById('ipSuspicious').textContent = result.suspicious;
            document.getElementById('ipHarmless').textContent = result.harmless;
            document.getElementById('ipUndetected').textContent = result.undetected;

            resultCard.hidden = false;

            message.textContent = 'IP analysis completed successfully.';
            message.className = 'ip-message success';

        } catch (error) {
            message.textContent = error.message;
            message.className = 'ip-message error';

        } finally {
            button.disabled = false;
            button.textContent = '⌘ ANALYZE IP';
        }
    });
</script>

@endsection
