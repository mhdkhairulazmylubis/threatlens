<?php

namespace App\Http\Controllers;

use App\Models\UrlScan;
use App\Services\VirusTotalService;
use Illuminate\Http\Request;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class UrlScanController extends Controller
{
    /**
     * Memulai pemindaian URL.
     */
    public function scan(
        Request $request,
        VirusTotalService $virusTotal
    ) {
        $validator = Validator::make($request->all(), [
            'url' => [
                'required',
                'string',
                'max:2048',
                'url',
                'regex:/^https?:\/\//i',
            ],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'URL tidak valid.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $url = $request->input('url');
        $host = parse_url($url, PHP_URL_HOST);

        // Tolak hostname lokal dan internal.
        if (
            !$host ||
            $host === 'localhost' ||
            str_ends_with(strtolower($host), '.localhost') ||
            str_ends_with(strtolower($host), '.local') ||
            str_ends_with(strtolower($host), '.internal')
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Alamat lokal atau internal tidak dapat dipindai.',
            ], 422);
        }

        // Tolak IP private dan reserved.
        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $publicIp = filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            );

            if ($publicIp === false) {
                return response()->json([
                    'success' => false,
                    'message' => 'IP private atau reserved tidak dapat dipindai.',
                ], 422);
            }
        }

        // Simpan data pemindaian.
        $scan = UrlScan::create([
            'user_id' => $request->user()->id,
            'url' => $url,
            'status' => 'pending',
        ]);

        try {
            // Kirim URL ke VirusTotal.
            $result = $virusTotal->scanUrl($url);

            $analysisId = data_get($result, 'data.id');

            if (!$analysisId) {
                throw new \RuntimeException(
                    'Analysis ID tidak ditemukan.'
                );
            }

            $scan->update([
                'analysis_id' => $analysisId,
                'status' => 'queued',
                'raw_result' => $result,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'URL berhasil dikirim untuk dianalisis.',
                'scan_id' => $scan->id,
                'status' => 'queued',
            ], 202);

        } catch (ConnectionException $e) {

            Log::error('VirusTotal Connection Error', [
                'message' => $e->getMessage(),
            ]);

            $scan->update([
                'status' => 'failed',
                'error_message' => 'Koneksi ke VirusTotal gagal.',
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat terhubung ke VirusTotal.',
            ], 503);

        } catch (RequestException $e) {

            $apiStatus = $e->response->status();

            $apiError = $e->response->json('error.message')
                ?? 'Tidak ada detail error dari VirusTotal.';

            Log::warning('VirusTotal URL Scan Rejected', [
                'api_status' => $apiStatus,
                'api_error' => $apiError,
            ]);

            $message = match ($apiStatus) {
                400 => 'Format URL ditolak oleh VirusTotal.',
                401 => 'API Key VirusTotal tidak valid.',
                403 => 'Akses VirusTotal ditolak. Periksa izin API.',
                429 => 'Kuota atau batas permintaan VirusTotal tercapai.',
                default => 'VirusTotal gagal memproses permintaan.',
            };

            $scan->update([
                'status' => 'failed',
                'error_message' => $message,
            ]);

            return response()->json([
                'success' => false,
                'message' => $message,
                'api_status' => $apiStatus,
            ], 502);

        } catch (\Throwable $e) {

            Log::error('ThreatLens URL Scanner Error', [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            $scan->update([
                'status' => 'failed',
                'error_message' => 'Terjadi kesalahan saat memulai analisis.',
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal memulai analisis URL.',
            ], 500);
        }
    }

    /**
     * Mengambil hasil analisis URL.
     */
    public function result(
        Request $request,
        UrlScan $scan,
        VirusTotalService $virusTotal
    ) {
        // Pastikan pengguna hanya mengakses hasil miliknya.
        abort_unless(
            $scan->user_id === $request->user()->id,
            404
        );

        if (!$scan->analysis_id) {
            return response()->json([
                'success' => false,
                'message' => 'Analysis ID belum tersedia.',
                'status' => $scan->status,
            ], 409);
        }

        try {
            $result = $virusTotal->getAnalysis(
                $scan->analysis_id
            );

            $attributes = data_get(
                $result,
                'data.attributes',
                []
            );

            $analysisStatus = $attributes['status'] ?? 'queued';

            if (in_array(
                $analysisStatus,
                ['queued', 'in-progress'],
                true
            )) {
                return response()->json([
                    'success' => true,
                    'status' => $analysisStatus,
                    'message' => 'Analisis masih berlangsung.',
                ], 202);
            }

            if ($analysisStatus !== 'completed') {
                $scan->update([
                    'status' => 'failed',
                    'error_message' => 'Analisis VirusTotal gagal.',
                ]);

                return response()->json([
                    'success' => false,
                    'status' => 'failed',
                    'message' => 'Analisis URL gagal diproses.',
                ], 502);
            }

            $stats = $attributes['stats'] ?? [];

            $malicious = (int) ($stats['malicious'] ?? 0);
            $suspicious = (int) ($stats['suspicious'] ?? 0);
            $harmless = (int) ($stats['harmless'] ?? 0);
            $undetected = (int) ($stats['undetected'] ?? 0);

            if ($malicious > 0) {
                $riskLevel = 'high';
            } elseif ($suspicious > 0) {
                $riskLevel = 'medium';
            } else {
                $riskLevel = 'low';
            }

            $scan->update([
                'status' => 'completed',
                'malicious' => $malicious,
                'suspicious' => $suspicious,
                'harmless' => $harmless,
                'undetected' => $undetected,
                'risk_level' => $riskLevel,
                'raw_result' => $result,
            ]);

            return response()->json([
                'success' => true,
                'status' => 'completed',
                'url' => $scan->url,
                'risk_level' => $riskLevel,
                'stats' => [
                    'malicious' => $malicious,
                    'suspicious' => $suspicious,
                    'harmless' => $harmless,
                    'undetected' => $undetected,
                ],
            ]);

        } catch (ConnectionException $e) {

            Log::error('VirusTotal Result Connection Error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Koneksi ke VirusTotal gagal.',
            ], 503);

        } catch (RequestException $e) {

            $apiStatus = $e->response->status();

            Log::warning('VirusTotal Result Rejected', [
                'api_status' => $apiStatus,
                'api_error' => $e->response->json('error.message'),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil hasil dari VirusTotal.',
                'api_status' => $apiStatus,
            ], 502);

        } catch (\Throwable $e) {

            Log::error('ThreatLens URL Result Error', [
                'message' => $e->getMessage(),
                'exception' => get_class($e),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengambil hasil analisis.',
            ], 500);
        }
    }

    /**
     * Menampilkan riwayat pemindaian.
     */
    public function history(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:completed,failed'],
            'risk' => ['nullable', 'in:low,medium,high'],
        ]);

        $query = UrlScan::where(
            'user_id',
            auth()->id()
        );

        if (!empty($filters['q'])) {
            $query->where(
                'url',
                'like',
                '%' . $filters['q'] . '%'
            );
        }

        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (!empty($filters['risk'])) {
            $query->where('risk_level', $filters['risk']);
        }

        $scans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view(
            'scanner.history',
            compact('scans', 'filters')
        );
    }

    /**
     * Menampilkan detail pemindaian.
     */
    public function detail(UrlScan $scan)
    {
        abort_unless(
            $scan->user_id === auth()->id(),
            404
        );

        return view('scanner.detail', compact('scan'));
    }
}
