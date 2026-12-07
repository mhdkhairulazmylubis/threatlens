<?php

namespace App\Http\Controllers;

use App\Models\IpScan;
use App\Services\VirusTotalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Auth;
use Throwable;

class IpScanController extends Controller
{
    // Menampilkan halaman IP Scanner
    public function index()
    {
        return view('scanner.ip');
    }

    // Melakukan analisis alamat IP
    public function scan(Request $request, VirusTotalService $virusTotal)
    {
        $validated = $request->validate([
            'ip_address' => ['required', 'ip'],
        ]);

        $ip = $validated['ip_address'];

        // Hanya mengizinkan IP publik
        if (
            filter_var(
                $ip,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            ) === false
        ) {
            return response()->json([
                'message' => 'Hanya IP publik yang dapat dianalisis.'
            ], 422);
        }

        // Menyimpan data awal pemindaian
        $scan = IpScan::create([
            'user_id' => Auth::id(),
            'ip_address' => $ip,
            'status' => 'pending',
        ]);

        try {
            // Mengambil laporan IP dari VirusTotal
            $result = $virusTotal->getIpReport($ip);

            $attributes = $result['data']['attributes'] ?? [];
            $stats = $attributes['last_analysis_stats'] ?? [];

            $malicious = $stats['malicious'] ?? 0;
            $suspicious = $stats['suspicious'] ?? 0;

            // Menentukan tingkat risiko
            $riskLevel = $malicious > 0
                ? 'high'
                : ($suspicious > 0 ? 'medium' : 'low');

            // Memperbarui hasil pemindaian
            $scan->update([
                'status' => 'completed',
                'malicious' => $malicious,
                'suspicious' => $suspicious,
                'harmless' => $stats['harmless'] ?? 0,
                'undetected' => $stats['undetected'] ?? 0,
                'risk_level' => $riskLevel,
                'raw_result' => $result,
            ]);

            return response()->json([
                'message' => 'IP analysis completed.',
                'scan_id' => $scan->id,
                'result' => [
                    'ip_address' => $ip,
                    'status' => $scan->status,
                    'risk_level' => $riskLevel,
                    'malicious' => $malicious,
                    'suspicious' => $suspicious,
                    'harmless' => $scan->harmless,
                    'undetected' => $scan->undetected,
                ],
            ]);

        } catch (RequestException $e) {

            $scan->update([
                'status' => 'failed',
                'error_message' => 'VirusTotal API request failed.',
            ]);

            Log::warning('ThreatLens IP Scanner API Error', [
                'status' => $e->response->status(),
            ]);

            return response()->json([
                'message' => 'VirusTotal gagal memberikan laporan IP.',
            ], 502);

        } catch (Throwable $e) {

            $scan->update([
                'status' => 'failed',
                'error_message' => 'IP analysis failed.',
            ]);

            Log::error('ThreatLens IP Scanner Error', [
                'message' => $e->getMessage(),
            ]);

            return response()->json([
                'message' => 'Terjadi kesalahan saat menganalisis IP.',
            ], 500);
        }
    }

    // Menampilkan riwayat pemindaian IP dengan pencarian dan filter
    public function history(Request $request)
    {
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:45'],
            'status' => ['nullable', 'in:completed,failed'],
            'risk' => ['nullable', 'in:low,medium,high'],
        ]);

        $query = IpScan::where('user_id', Auth::id());

        // Pencarian berdasarkan alamat IP
        if (!empty($filters['q'])) {
            $query->where(
                'ip_address',
                'like',
                '%' . $filters['q'] . '%'
            );
        }

        // Filter berdasarkan status
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        // Filter berdasarkan tingkat risiko
        if (!empty($filters['risk'])) {
            $query->where('risk_level', $filters['risk']);
        }

        // Mengambil data terbaru dengan pagination
        $scans = $query->latest()
            ->paginate(10)
            ->withQueryString();

        return view('scanner.ip-history', compact('scans', 'filters'));
    }

    // Menampilkan detail hasil pemindaian IP
    public function detail(IpScan $scan)
    {
        // Memastikan data hanya dapat diakses pemiliknya
        abort_unless($scan->user_id === Auth::id(), 404);

        return view('scanner.ip-detail', compact('scan'));
    }
}
