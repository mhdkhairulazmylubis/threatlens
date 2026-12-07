document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('scanForm');
    const input = document.getElementById('url');
    const button = document.getElementById('scanButton');
    const message = document.getElementById('scanMessage');
    const resultCard = document.getElementById('resultCard');

    let isScanning = false;

    function showMessage(text, type = 'success') {
        message.textContent = text;
        message.className = `scan-message ${type}`;
        message.hidden = false;
    }

    function setLoading(loading) {
        button.disabled = loading;
        button.textContent = loading
            ? 'Scanning...'
            : 'Scan Now ↗';

        isScanning = loading;
    }

    function showResult(data) {
        document.getElementById('resultTitle').textContent =
            'Analysis Completed';

        document.getElementById('resultUrl').textContent =
            data.url;

        const risk = document.getElementById('riskLevel');

        risk.textContent = `RISK LEVEL: ${data.risk_level}`;
        risk.className = `risk-level ${data.risk_level}`;

        document.getElementById('malicious').textContent =
            data.stats.malicious;

        document.getElementById('suspicious').textContent =
            data.stats.suspicious;

        document.getElementById('harmless').textContent =
            data.stats.harmless;

        document.getElementById('undetected').textContent =
            data.stats.undetected;

        resultCard.hidden = false;
        resultCard.scrollIntoView({
            behavior: 'smooth',
            block: 'center'
        });
    }

    async function getResult(scanId) {
        const endpoint =
            `${window.scannerConfig.resultUrl}/${encodeURIComponent(scanId)}/result`;

        const maxAttempts = 20;
        const interval = 8000;

        for (let attempt = 1; attempt <= maxAttempts; attempt++) {

            await new Promise(resolve =>
                setTimeout(resolve, interval)
            );

            showMessage(
                `VirusTotal sedang menganalisis URL... Percobaan ${attempt}/${maxAttempts}`,
                'success'
            );

            const response = await fetch(endpoint, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json'
                }
            });

            const data = await response.json();

            if (response.status === 200 && data.status === 'completed') {
                showResult(data);
                showMessage(
                    'Analisis URL berhasil diselesaikan.',
                    'success'
                );
                return;
            }

            if (response.status === 202) {
                continue;
            }

            throw new Error(
                data.message || 'Gagal mengambil hasil analisis.'
            );
        }

        throw new Error(
            'Analisis belum selesai setelah batas waktu polling. Kamu bisa mencoba mengambil hasilnya kembali.'
        );
    }

    form.addEventListener('submit', async (event) => {
        event.preventDefault();

        if (isScanning) return;

        const url = input.value.trim();

        if (!url) {
            showMessage('Masukkan URL terlebih dahulu.', 'error');
            return;
        }

        setLoading(true);
        resultCard.hidden = true;

        showMessage(
            'Mengirim URL ke VirusTotal...',
            'success'
        );

        try {
            const response = await fetch(
                window.scannerConfig.scanUrl,
                {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN':
                            window.scannerConfig.csrfToken
                    },
                    body: JSON.stringify({ url })
                }
            );

            const data = await response.json();

            if (!response.ok) {
                throw new Error(
                    data.message || 'Gagal memulai pemindaian.'
                );
            }

            if (!data.scan_id) {
                throw new Error('Scan ID tidak ditemukan.');
            }

            showMessage(
                'URL berhasil dikirim. Menunggu hasil analisis VirusTotal...',
                'success'
            );

            await getResult(data.scan_id);

        } catch (error) {
            showMessage(error.message, 'error');

        } finally {
            setLoading(false);
        }
    });
});
