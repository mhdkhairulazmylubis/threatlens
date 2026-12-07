<?php

namespace App\Http\Controllers;

use App\Models\FileScan;
use App\Services\VirusTotalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;
use Throwable;

class FileScanController extends Controller
{
    // =====================================
    // FILE SCANNER PAGE
    // =====================================

    public function index()
    {
        return view('scanner.file');
    }

    // =====================================
    // FILE SCAN HISTORY
    // =====================================

    public function history()
    {
        $scans = FileScan::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('scanner.file-history', compact('scans'));
    }

    // =====================================
    // FILE SCAN DETAIL
    // =====================================

    public function detail(FileScan $scan)
    {
        abort_unless($scan->user_id === Auth::id(), 404);

        return view('scanner.file-detail', compact('scan'));
    }

    // =====================================
    // SCAN FILE
    // =====================================

    public function scan(
        Request $request,
        VirusTotalService $virusTotal
    ) {
        $request->validate([
            'file' => [
                'required',
                'file',
                'max:20480',
                'mimes:pdf,txt,jpg,jpeg,png,doc,docx',
                'extensions:pdf,txt,jpg,jpeg,png,doc,docx',
            ],
        ]);

        $file = $request->file('file');

        // Simpan file di private storage
        $path = $file->store('file-scans', 'local');

        if (!$path) {
            return response()->json([
                'message' => 'File gagal disimpan.',
            ], 500);
        }

        // Hitung SHA-256
        $fullPath = Storage::disk('local')->path($path);
        $hash = hash_file('sha256', $fullPath);

        if ($hash === false) {
            Storage::disk('local')->delete($path);

            return response()->json([
                'message' => 'Gagal menghitung SHA-256.',
            ], 500);
        }

        // Simpan data awal
        $scan = FileScan::create([
            'user_id' => Auth::id(),
            'file_name' => $file->getClientOriginalName(),
            'file_path' => $path,
            'file_hash' => $hash,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'status' => 'pending',
        ]);

        try {
            // Cari laporan berdasarkan SHA-256
            $report = $virusTotal->getFileReport($hash);

            $stats = $report['data']['attributes']['last_analysis_stats'] ?? null;

            if (!is_array($stats)) {
                $scan->update([
                    'status' => 'failed',
                    'error_message' => 'Statistik analisis VirusTotal tidak tersedia.',
                ]);

                return response()->json([
                    'message' => 'Laporan ditemukan, tetapi statistik analisis belum tersedia.',
                    'scan_id' => $scan->id,
                ], 200);
            }

            $malicious = (int) ($stats['malicious'] ?? 0);
            $suspicious = (int) ($stats['suspicious'] ?? 0);
            $harmless = (int) ($stats['harmless'] ?? 0);
            $undetected = (int) ($stats['undetected'] ?? 0);

            $riskLevel = $this->determineRisk(
                $malicious,
                $suspicious
            );

            $scan->update([
                'status' => 'completed',
                'malicious' => $malicious,
                'suspicious' => $suspicious,
                'harmless' => $harmless,
                'undetected' => $undetected,
                'risk_level' => $riskLevel,
                'raw_result' => $report,
            ]);

        } catch (RequestException $e) {

            // Hash belum ditemukan
            if ($e->response && $e->response->status() === 404) {

                $scan->update([
                    'status' => 'not_found',
                    'error_message' => 'Laporan file belum tersedia di VirusTotal.',
                ]);

                return response()->json([
                    'message' => 'Hash file belum ditemukan di VirusTotal.',
                    'scan_id' => $scan->id,
                    'result' => [
                        'file_name' => $scan->file_name,
                        'file_hash' => $scan->file_hash,
                        'file_size' => $scan->file_size,
                        'mime_type' => $scan->mime_type,
                        'status' => $scan->status,
                    ],
                    'upload_required' => true,
                ], 200);
            }

            $scan->update([
                'status' => 'failed',
                'error_message' => 'Terjadi kesalahan saat menghubungi VirusTotal.',
            ]);

            return response()->json([
                'message' => 'Pemeriksaan VirusTotal gagal. Periksa koneksi atau API Key.',
                'scan_id' => $scan->id,
            ], 502);
        }

        return response()->json([
            'message' => 'File berhasil dianalisis oleh VirusTotal.',
            'scan_id' => $scan->id,
            'result' => [
                'file_name' => $scan->file_name,
                'file_hash' => $scan->file_hash,
                'file_size' => $scan->file_size,
                'mime_type' => $scan->mime_type,
                'status' => $scan->status,
                'malicious' => $scan->malicious,
                'suspicious' => $scan->suspicious,
                'harmless' => $scan->harmless,
                'undetected' => $scan->undetected,
                'risk_level' => $scan->risk_level,
            ],
        ], 200);
    }

    // =====================================
    // UPLOAD FILE TO VIRUSTOTAL
    // =====================================

    public function uploadToVirusTotal(
        Request $request,
        FileScan $scan,
        VirusTotalService $virusTotal
    ) {
        abort_unless($scan->user_id === Auth::id(), 404);

        if ($scan->status !== 'not_found') {
            return response()->json([
                'message' => 'File tidak berada dalam status yang dapat diunggah.',
            ], 422);
        }

        if (
            !$scan->file_path ||
            !Storage::disk('local')->exists($scan->file_path)
        ) {
            return response()->json([
                'message' => 'File tidak ditemukan di penyimpanan aplikasi.',
            ], 404);
        }

        try {
            $contents = Storage::disk('local')->get($scan->file_path);

            $response = $virusTotal->uploadFile(
                $contents,
                $scan->file_name
            );

            $analysisId = $response['data']['id'] ?? null;

            if (!$analysisId) {
                throw new \RuntimeException(
                    'Analysis ID tidak ditemukan dari respons VirusTotal.'
                );
            }

            $scan->update([
                'status' => 'queued',
                'analysis_id' => $analysisId,
                'error_message' => null,
            ]);

            return response()->json([
                'message' => 'File berhasil dikirim ke VirusTotal dan sedang menunggu analisis.',
                'scan_id' => $scan->id,
                'status' => $scan->status,
            ]);

        } catch (Throwable $e) {

            Log::error('ThreatLens File Upload Error', [
                'scan_id' => $scan->id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal mengirim file ke VirusTotal. Periksa koneksi atau API Key.',
            ], 502);
        }
    }

    // =====================================
    // CHECK VIRUSTOTAL RESULT
    // =====================================

    public function checkResult(
        Request $request,
        FileScan $scan,
        VirusTotalService $virusTotal
    ) {
        abort_unless($scan->user_id === Auth::id(), 404);

        if (!$scan->analysis_id) {
            return response()->json([
                'message' => 'Analysis ID belum tersedia.',
                'status' => $scan->status,
            ], 422);
        }

        try {
            $analysis = $virusTotal->getAnalysis($scan->analysis_id);

            $attributes = $analysis['data']['attributes'] ?? [];

            $analysisStatus = $attributes['status'] ?? 'queued';

            if ($analysisStatus !== 'completed') {
                return response()->json([
                    'message' => 'Analisis VirusTotal masih berlangsung.',
                    'status' => 'queued',
                ]);
            }

            $stats = $attributes['stats'] ?? [];

            $malicious = (int) ($stats['malicious'] ?? 0);
            $suspicious = (int) ($stats['suspicious'] ?? 0);
            $harmless = (int) ($stats['harmless'] ?? 0);
            $undetected = (int) ($stats['undetected'] ?? 0);

            $riskLevel = $this->determineRisk(
                $malicious,
                $suspicious
            );

            $scan->update([
                'status' => 'completed',
                'malicious' => $malicious,
                'suspicious' => $suspicious,
                'harmless' => $harmless,
                'undetected' => $undetected,
                'risk_level' => $riskLevel,
                'raw_result' => $analysis,
                'error_message' => null,
            ]);

            return response()->json([
                'message' => 'Analisis file berhasil diselesaikan.',
                'status' => 'completed',
                'result' => [
                    'file_name' => $scan->file_name,
                    'file_hash' => $scan->file_hash,
                    'malicious' => $malicious,
                    'suspicious' => $suspicious,
                    'harmless' => $harmless,
                    'undetected' => $undetected,
                    'risk_level' => $riskLevel,
                ],
            ]);

        } catch (Throwable $e) {

            Log::error('ThreatLens File Analysis Error', [
                'scan_id' => $scan->id,
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Gagal mengambil hasil analisis VirusTotal.',
            ], 502);
        }
    }

    // =====================================
    // RISK LEVEL HELPER
    // =====================================

    private function determineRisk(
        int $malicious,
        int $suspicious
    ): string {
        if ($malicious > 0) {
            return 'high';
        }

        if ($suspicious > 0) {
            return 'medium';
        }

        return 'low';
    }
}
