@extends('layouts.threatlens')

@section('title', 'File Scanner - ThreatLens')
@section('breadcrumb', 'File Scanner')
@section('page-heading', 'File Security Analysis')

@section('styles')
    <link rel="stylesheet" href="{{ asset('css/file-scanner.css') }}">
@endsection

@section('content')

<div class="file-page">

    <!-- PAGE HEADER -->
    <section class="file-header">
        <div>
            <span class="file-eyebrow">THREAT INTELLIGENCE / FILE ANALYSIS</span>
            <h1>File Security Scanner</h1>
            <p>
                Analyze uploaded files using SHA-256 hashing and VirusTotal
                threat intelligence to identify potential security risks.
            </p>
        </div>

        <a href="#" class="file-header-status">
            <span>●</span> PRIVATE STORAGE
        </a>
    </section>


    <!-- UPLOAD PANEL -->
    <section class="file-upload-panel">

        <div class="file-panel-heading">
            <div class="file-panel-icon">▤</div>
            <div>
                <h3>File Intelligence Scanner</h3>
                <p>Upload a file to calculate its SHA-256 hash and check its reputation.</p>
            </div>
        </div>

        <form
            id="fileScanForm"
            action="{{ route('file-scanner.scan') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <label for="fileInput" class="file-dropzone">

                <div class="file-upload-icon">↑</div>

                <h3>Drop your file here</h3>

                <p>Click to browse and select a file from your device</p>

                <span class="file-format-note">
                    PDF, TXT, DOC, DOCX, JPG, JPEG, PNG · MAXIMUM 20 MB
                </span>

            </label>

            <input
                type="file"
                id="fileInput"
                name="file"
                class="file-input"
                accept=".pdf,.txt,.doc,.docx,.jpg,.jpeg,.png"
                required
            >

            <div id="selectedFile" class="file-selected"></div>

            <button
                type="submit"
                id="scanButton"
                class="file-scan-button"
            >
                ◈ CALCULATE SHA-256
            </button>

            <div
                id="fileMessage"
                class="file-message"
                role="status"
                aria-live="polite"
            ></div>

        </form>

        <div class="file-notice">
            <span>ⓘ</span>
            <p>
                <strong>Privacy Notice:</strong>
                Files are stored in the application's private storage.
                The system initially sends only the SHA-256 hash to VirusTotal.
                File contents are not uploaded automatically.
            </p>
        </div>

    </section>


    <!-- ANALYSIS RESULT -->
    <section class="file-result-panel" id="fileResult">

        <div class="file-section-heading">
            <div>
                <span class="file-eyebrow">SCAN INTELLIGENCE</span>
                <h2>File Analysis Overview</h2>
                <p>File metadata and security reputation assessment.</p>
            </div>

            <span class="file-analysis-indicator">
                ● ANALYSIS RESULT
            </span>
        </div>


        <!-- FILE INFORMATION -->
        <div class="file-information-panel">

            <div class="file-result-heading">
                <h3>File Information</h3>
                <span class="file-result-icon">▤</span>
            </div>

            <div class="file-information-grid">

                <div class="file-information-item">
                    <span>FILE NAME</span>
                    <strong id="resultName">-</strong>
                </div>

                <div class="file-information-item">
                    <span>FILE SIZE</span>
                    <strong id="resultSize">-</strong>
                </div>

                <div class="file-information-item">
                    <span>MIME TYPE</span>
                    <strong id="resultMime">-</strong>
                </div>

                <div class="file-information-item">
                    <span>ANALYSIS STATUS</span>
                    <strong id="resultStatus">-</strong>
                </div>

            </div>

            <div class="file-hash-container">
                <span>SHA-256 CHECKSUM</span>
                <strong id="resultHash" class="file-hash-value">-</strong>
            </div>

            <div class="file-risk-container">
                <span class="file-eyebrow">RISK CLASSIFICATION</span>
                <strong id="resultRisk" class="file-risk risk-unknown">
                    -
                </strong>
            </div>

        </div>


        <!-- DETECTION STATISTICS -->
        <div class="file-section">

            <div class="file-section-heading">
                <div>
                    <span class="file-eyebrow">THREAT DETECTION</span>
                    <h2>Security Engine Statistics</h2>
                    <p>Distribution of file reputation analysis results.</p>
                </div>
            </div>

            <div class="file-stats-grid">

                <div class="file-stat malicious">
                    <span>MALICIOUS DETECTIONS</span>
                    <strong id="resultMalicious">-</strong>
                    <small>Malicious engines</small>
                </div>

                <div class="file-stat suspicious">
                    <span>SUSPICIOUS DETECTIONS</span>
                    <strong id="resultSuspicious">-</strong>
                    <small>Suspicious engines</small>
                </div>

                <div class="file-stat harmless">
                    <span>HARMLESS DETECTIONS</span>
                    <strong id="resultHarmless">-</strong>
                    <small>Harmless engines</small>
                </div>

                <div class="file-stat undetected">
                    <span>UNDETECTED RESULTS</span>
                    <strong id="resultUndetected">-</strong>
                    <small>Undetected engines</small>
                </div>

            </div>

        </div>


        <!-- UPLOAD CONSENT -->
        <div id="uploadConsentArea" class="file-consent-area">

            <div class="file-consent-heading">
                <span>⚠</span>
                <h3>VirusTotal Upload Permission Required</h3>
            </div>

            <p>
                Hash file belum ditemukan di VirusTotal. Jika melanjutkan,
                seluruh isi file akan dikirim ke VirusTotal untuk dianalisis.
                Pastikan file tidak mengandung informasi pribadi atau rahasia.
            </p>

            <button
                type="button"
                id="uploadVirusTotalButton"
                class="file-consent-button"
                data-upload-url="{{ route('file-scanner.upload', ['scan' => '__SCAN_ID__']) }}"
            >
                ↑ SETUJUI DAN UPLOAD KE VIRUSTOTAL
            </button>

        </div>


        <!-- DISCLAIMER -->
        <div class="file-disclaimer">
            <span>ⓘ</span>
            <p>
                A low-risk result does not guarantee that a file is completely safe.
                An undetected file has not necessarily been verified as harmless.
            </p>
        </div>

    </section>


    <!-- SCANNER CAPABILITIES -->
    <section class="file-section file-capabilities-section">

        <div class="file-section-heading">
            <div>
                <span class="file-eyebrow">SECURITY OPERATIONS</span>
                <h2>Inspection Capabilities</h2>
                <p>Core capabilities of the file security scanner.</p>
            </div>
        </div>

        <div class="file-capabilities-grid">

            <div class="file-capability-card">
                <span>01 / HASH VERIFICATION</span>
                <h3>SHA-256 Calculation</h3>
                <p>
                    Generate a unique SHA-256 checksum to identify the uploaded file.
                </p>
            </div>

            <div class="file-capability-card">
                <span>02 / THREAT INTELLIGENCE</span>
                <h3>File Reputation Analysis</h3>
                <p>
                    Search existing file reputation reports through VirusTotal.
                </p>
            </div>

            <div class="file-capability-card">
                <span>03 / MALWARE DETECTION</span>
                <h3>Threat Classification</h3>
                <p>
                    Review malicious, suspicious, harmless, and undetected results.
                </p>
            </div>

        </div>

    </section>

</div>


<!-- UPLOAD CONFIRMATION MODAL -->
<div class="file-upload-modal" id="uploadModal">

    <div class="file-modal-content">

        <div class="file-modal-icon">⚠</div>

        <h2>Confirm File Upload</h2>

        <p>
            You are about to send the complete file to VirusTotal
            for security analysis.
        </p>

        <div class="file-modal-warning">
            <strong>Privacy Warning</strong>
            <p>
                The entire file will be shared with VirusTotal.
                Do not upload files containing personal, confidential,
                or sensitive information.
            </p>
        </div>

        <div class="file-modal-actions">

            <button
                type="button"
                class="file-modal-cancel"
                id="cancelUpload"
            >
                CANCEL
            </button>

            <button
                type="button"
                class="file-modal-confirm"
                id="confirmUpload"
            >
                AGREE & UPLOAD
            </button>

        </div>

    </div>

</div>

@endsection


@section('scripts')

<script>
    // =====================================
    // ELEMENT REFERENCES
    // =====================================

    const form = document.getElementById('fileScanForm');
    const fileInput = document.getElementById('fileInput');
    const selectedFile = document.getElementById('selectedFile');
    const scanButton = document.getElementById('scanButton');
    const fileMessage = document.getElementById('fileMessage');
    const fileResult = document.getElementById('fileResult');

    const uploadConsentArea = document.getElementById('uploadConsentArea');
    const uploadButton = document.getElementById('uploadVirusTotalButton');

    const uploadModal = document.getElementById('uploadModal');
    const cancelUpload = document.getElementById('cancelUpload');
    const confirmUpload = document.getElementById('confirmUpload');

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    ).content;

    let currentScanId = null;

    const resultUrlTemplate = @json(
        route('file-scanner.result', ['scan' => '__SCAN_ID__'])
    );


    // =====================================
    // HELPER: UPDATE MESSAGE
    // =====================================

    function showFileMessage(message, type = '') {
        fileMessage.textContent = message;
        fileMessage.className = 'file-message';

        if (type) {
            fileMessage.classList.add(type);
        }
    }


    // =====================================
    // HELPER: UPDATE RISK LEVEL
    // =====================================

    function updateRiskLevel(riskLevel) {
        const riskElement = document.getElementById('resultRisk');

        riskElement.textContent = riskLevel
            ? riskLevel.toUpperCase()
            : 'BELUM DIKETAHUI';

        riskElement.className = 'file-risk';

        if (riskLevel === 'high') {
            riskElement.classList.add('risk-high');
        } else if (riskLevel === 'medium') {
            riskElement.classList.add('risk-medium');
        } else if (riskLevel === 'low') {
            riskElement.classList.add('risk-low');
        } else {
            riskElement.classList.add('risk-unknown');
        }
    }


    // =====================================
    // HELPER: UPDATE STATISTICS
    // =====================================

    function updateFileStatistics(result) {
        document.getElementById('resultMalicious').textContent =
            result.malicious ?? 0;

        document.getElementById('resultSuspicious').textContent =
            result.suspicious ?? 0;

        document.getElementById('resultHarmless').textContent =
            result.harmless ?? 0;

        document.getElementById('resultUndetected').textContent =
            result.undetected ?? 0;

        updateRiskLevel(result.risk_level);
    }


    // =====================================
    // SELECTED FILE
    // =====================================

    fileInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            selectedFile.style.display = 'none';
            selectedFile.textContent = '';
            return;
        }

        selectedFile.style.display = 'block';

        selectedFile.textContent =
            '▤  ' + file.name +
            '  ·  ' + (file.size / 1024 / 1024).toFixed(2) + ' MB';
    });


    // =====================================
    // FILE SCAN PROCESS
    // =====================================

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (!fileInput.files.length) {
            showFileMessage('Pilih file terlebih dahulu.', 'error');
            return;
        }

        scanButton.disabled = true;
        scanButton.textContent = 'PROCESSING...';

        showFileMessage('Calculating SHA-256 and checking VirusTotal...', 'loading');

        fileResult.style.display = 'none';
        uploadConsentArea.style.display = 'none';

        uploadButton.disabled = false;
        uploadButton.textContent = '↑ SETUJUI DAN UPLOAD KE VIRUSTOTAL';

        currentScanId = null;
        uploadModal.style.display = 'none';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: new FormData(form)
            });

            const data = await response.json();

            if (!response.ok) {
                let message = data.message || 'File gagal diproses.';

                if (data.errors) {
                    message = Object.values(data.errors).flat().join(' ');
                }

                throw new Error(message);
            }

            if (!data.result) {
                throw new Error(
                    data.message || 'Hasil analisis tidak tersedia.'
                );
            }

            currentScanId = data.scan_id;

            // FILE INFORMATION

            document.getElementById('resultName').textContent =
                data.result.file_name || '-';

            document.getElementById('resultHash').textContent =
                data.result.file_hash || '-';

            document.getElementById('resultSize').textContent =
                (Number(data.result.file_size || 0) / 1024).toFixed(2) + ' KB';

            document.getElementById('resultMime').textContent =
                data.result.mime_type || 'Unknown';

            document.getElementById('resultStatus').textContent =
                data.result.status || '-';


            // HASH NOT FOUND

            if (data.result.status === 'not_found') {
                document.getElementById('resultMalicious').textContent = '-';
                document.getElementById('resultSuspicious').textContent = '-';
                document.getElementById('resultHarmless').textContent = '-';
                document.getElementById('resultUndetected').textContent = '-';

                updateRiskLevel(null);

                showFileMessage(
                    'Hash belum ditemukan di VirusTotal. File belum dinilai aman atau berbahaya. Isi file belum dikirim ke VirusTotal.',
                    'warning'
                );

                uploadConsentArea.style.display = 'block';
                fileResult.style.display = 'block';

                fileResult.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });

                return;
            }


            // EXISTING VIRUSTOTAL REPORT

            updateFileStatistics(data.result);

            showFileMessage(
                data.message || 'File analysis completed.',
                'success'
            );

            fileResult.style.display = 'block';

            fileResult.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        } catch (error) {
            showFileMessage(error.message, 'error');

        } finally {
            scanButton.disabled = false;
            scanButton.textContent = '◈ CALCULATE SHA-256';
        }
    });


    // =====================================
    // OPEN UPLOAD CONFIRMATION
    // =====================================

    uploadButton.addEventListener('click', function () {
        if (!currentScanId) {
            showFileMessage('ID scan tidak ditemukan.', 'error');
            return;
        }

        uploadModal.style.display = 'flex';
    });


    // =====================================
    // CANCEL UPLOAD
    // =====================================

    cancelUpload.addEventListener('click', function () {
        uploadModal.style.display = 'none';
    });


    // =====================================
    // POLL VIRUSTOTAL ANALYSIS
    // =====================================

    async function pollFileAnalysis(scanId) {
        const resultUrl = resultUrlTemplate.replace(
            '__SCAN_ID__',
            encodeURIComponent(scanId)
        );

        for (let attempt = 1; attempt <= 12; attempt++) {
            await new Promise(resolve => setTimeout(resolve, 7000));

            try {
                const response = await fetch(resultUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                if (!response.ok) {
                    throw new Error(
                        data.message || 'Gagal mengambil hasil analisis.'
                    );
                }

                if (data.status === 'completed' && data.result) {
                    document.getElementById('resultStatus').textContent =
                        'Completed';

                    updateFileStatistics(data.result);

                    showFileMessage(
                        'Analisis file berhasil diselesaikan.',
                        'success'
                    );

                    return;
                }

                showFileMessage(
                    `Analisis masih berlangsung... (${attempt}/12)`,
                    'loading'
                );

            } catch (error) {
                showFileMessage(error.message, 'error');
                return;
            }
        }

        showFileMessage(
            'Analisis masih berlangsung. Silakan cek hasilnya kembali nanti.',
            'warning'
        );
    }


    // =====================================
    // UPLOAD AFTER USER CONSENT
    // =====================================

    confirmUpload.addEventListener('click', async function () {
        if (!currentScanId) {
            showFileMessage('ID scan tidak ditemukan.', 'error');
            uploadModal.style.display = 'none';
            return;
        }

        uploadModal.style.display = 'none';

        uploadButton.disabled = true;
        confirmUpload.disabled = true;

        uploadButton.textContent = 'UPLOADING...';
        confirmUpload.textContent = 'SENDING...';

        try {
            const uploadUrl = uploadButton.dataset.uploadUrl.replace(
                '__SCAN_ID__',
                encodeURIComponent(currentScanId)
            );

            const response = await fetch(uploadUrl, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Upload gagal.');
            }

            document.getElementById('resultStatus').textContent =
                data.status || 'queued';

            showFileMessage(
                data.message || 'File berhasil dikirim ke VirusTotal.',
                'loading'
            );

            // HIDE CONSENT BUTTON

            uploadConsentArea.style.display = 'none';

            // START AUTOMATIC ANALYSIS CHECK

            if (data.status === 'queued' && data.scan_id) {
                await pollFileAnalysis(data.scan_id);
            }

        } catch (error) {
            showFileMessage(error.message, 'error');

            uploadButton.disabled = false;
            uploadButton.textContent = 'COBA UPLOAD LAGI';

        } finally {
            confirmUpload.disabled = false;
            confirmUpload.textContent = 'AGREE & UPLOAD';
        }
    });


    // =====================================
    // CLOSE MODAL
    // =====================================

    uploadModal.addEventListener('click', function (event) {
        if (event.target === uploadModal) {
            uploadModal.style.display = 'none';
        }
    });

</script>

@endsection
