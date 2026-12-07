@extends('layouts.threatlens')

@section('title', 'Domain Analyzer - ThreatLens')
@section('breadcrumb', 'Domain Analyzer')
@section('page-heading', 'Domain Security Analysis')
@section('styles')
    <link rel="stylesheet" href="{{ asset('css/domain.css') }}">
@endsection

@section('content')

<!-- PAGE HEADER -->
<section class="domain-header">
    <div class="domain-heading">
        <span class="domain-eyebrow">THREAT INTELLIGENCE / DOMAIN ANALYSIS</span>
        <h1>Domain Analyzer</h1>
        <p>
            Investigate domain reputation, DNS infrastructure,
            and potential security threats.
        </p>
    </div>

    <div class="domain-header-actions">
        <a href="{{ route('domain-scanner.history') }}"
           class="domain-btn secondary">
            ◷ Scan History
        </a>
    </div>
</section>

<!-- SCANNER -->
<section class="domain-scanner-panel">

    <div class="domain-panel-heading">
        <div class="domain-panel-icon">⌕</div>

        <div>
            <h3>Domain Intelligence Scanner</h3>
            <p>Enter a domain to initiate security analysis</p>
        </div>
    </div>

    <form id="domainForm">
        @csrf

        <label for="domain" class="domain-input-label">
            TARGET DOMAIN
        </label>

        <div class="domain-input-group">
            <input
                type="text"
                id="domain"
                name="domain"
                class="domain-input"
                placeholder="example.com"
                required
            >

            <button type="submit" id="scanButton" class="domain-btn">
                ⌕ ANALYZE DOMAIN
            </button>
        </div>

        <p class="domain-hint">
            Supported input: example.com | Enter domain without http:// or https://
        </p>
    </form>

    <div id="message" class="domain-message"></div>

</section>

<!-- ANALYSIS RESULT -->
<section id="result" style="display:none;">

    <div class="domain-section-title">
        <div>
            <span class="domain-eyebrow">SCAN INTELLIGENCE</span>
            <h2>Analysis Overview</h2>
            <p>Security intelligence retrieved from VirusTotal.</p>
        </div>

        <span class="domain-status completed" id="resultStatus">
            COMPLETED
        </span>
    </div>

    <!-- DOMAIN INFORMATION -->
    <div class="domain-info-grid">

        <div class="domain-info-card">
            <span>TARGET DOMAIN</span>
            <strong id="resultDomain">-</strong>
        </div>

        <div class="domain-info-card">
            <span>RESOLVED IP ADDRESS</span>
            <strong id="resultIP">-</strong>
        </div>

        <div class="domain-info-card">
            <span>SECURITY RISK LEVEL</span>
            <strong>
                <span id="resultRisk" class="domain-risk unknown">-</span>
            </strong>
        </div>

    </div>

    <!-- VIRUSTOTAL STATISTICS -->
    <div class="domain-section">

        <div class="domain-section-title">
            <div>
                <span class="domain-eyebrow">THREAT DETECTION</span>
                <h2>VirusTotal Detection Statistics</h2>
                <p>Distribution of security engine analysis results.</p>
            </div>
        </div>

        <div class="domain-stats-grid">

            <div class="domain-stat-card malicious">
                <span>MALICIOUS DETECTIONS</span>
                <strong id="malicious">0</strong>
            </div>

            <div class="domain-stat-card suspicious">
                <span>SUSPICIOUS DETECTIONS</span>
                <strong id="suspicious">0</strong>
            </div>

            <div class="domain-stat-card harmless">
                <span>HARMLESS DETECTIONS</span>
                <strong id="harmless">0</strong>
            </div>

            <div class="domain-stat-card undetected">
                <span>UNDETECTED RESULTS</span>
                <strong id="undetected">0</strong>
            </div>

        </div>

    </div>

    <div style="margin-top:20px;">
        <p style="font-size:10px;color:#89999c;line-height:1.8;">
            Note: A low-risk result does not guarantee that a domain is completely safe.
            Detection results depend on available security engines.
        </p>
    </div>

</section>

@endsection

@section('scripts')
<script>
    const form = document.getElementById('domainForm');
    const button = document.getElementById('scanButton');
    const message = document.getElementById('message');
    const result = document.getElementById('result');

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        button.disabled = true;
        button.textContent = 'ANALYZING...';

        message.className = 'domain-message loading';
        message.textContent = 'Analyzing domain reputation and DNS information...';

        result.style.display = 'none';

        try {
            const response = await fetch(
                "{{ route('domain-scanner.scan') }}",
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector(
                            'meta[name="csrf-token"]'
                        ).content
                    },
                    body: JSON.stringify({
                        domain: document.getElementById('domain').value
                    })
                }
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Domain analysis failed.');
            }

            const scan = data.result;

            document.getElementById('resultDomain').textContent =
                scan.domain;

            document.getElementById('resultIP').textContent =
                scan.ip_address || 'Not found';

            const status = document.getElementById('resultStatus');

            status.textContent = scan.status.toUpperCase();
            status.className = 'domain-status ' + scan.status;

            const risk = document.getElementById('resultRisk');

            risk.textContent = scan.risk_level || 'UNKNOWN';
            risk.className = 'domain-risk ' + (scan.risk_level || 'unknown');

            document.getElementById('malicious').textContent =
                scan.malicious;

            document.getElementById('suspicious').textContent =
                scan.suspicious;

            document.getElementById('harmless').textContent =
                scan.harmless;

            document.getElementById('undetected').textContent =
                scan.undetected;

            result.style.display = 'block';

            message.className = 'domain-message success';
            message.textContent = data.message;

        } catch (error) {
            message.className = 'domain-message error';
            message.textContent = error.message;

        } finally {
            button.disabled = false;
            button.textContent = '⌕ ANALYZE DOMAIN';
        }
    });
</script>
@endsection
