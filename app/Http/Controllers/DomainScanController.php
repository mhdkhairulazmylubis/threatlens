<?php

namespace App\Http\Controllers;

use App\Models\DomainScan;
use App\Services\VirusTotalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class DomainScanController extends Controller
{
    public function index()
    {
        return view('scanner.domain');
    }

    public function scan(Request $request, VirusTotalService $virusTotal)
    {
        $request->validate([
            'domain' => [
                'required',
                'string',
                'max:253',
                'regex:/^(?=.{1,253}$)(?:[a-zA-Z0-9](?:[a-zA-Z0-9-]{0,61}[a-zA-Z0-9])?\.)+[a-zA-Z]{2,}$/',
            ],
        ]);

        $domain = strtolower(trim($request->domain));

        $scan = DomainScan::create([
            'user_id' => Auth::id(),
            'domain' => $domain,
            'status' => 'pending',
        ]);

        try {
            $response = $virusTotal->getDomainReport($domain);

            $attributes = $response['data']['attributes'] ?? [];
            $stats = $attributes['last_analysis_stats'] ?? [];

            $malicious = (int) ($stats['malicious'] ?? 0);
            $suspicious = (int) ($stats['suspicious'] ?? 0);
            $harmless = (int) ($stats['harmless'] ?? 0);
            $undetected = (int) ($stats['undetected'] ?? 0);

            $riskLevel = 'low';

            if ($malicious > 0) {
                $riskLevel = 'high';
            } elseif ($suspicious > 0) {
                $riskLevel = 'medium';
            }

            $ipAddress = gethostbyname($domain);

            if ($ipAddress === $domain) {
                $ipAddress = null;
            }

            $dnsRecords = [];

            try {
                $records = dns_get_record($domain, DNS_A | DNS_AAAA | DNS_MX | DNS_NS | DNS_TXT);

                $dnsRecords = array_map(function ($record) {
                    return array_filter($record, function ($value) {
                        return is_scalar($value);
                    });
                }, $records);
            } catch (Throwable $exception) {
                Log::warning('Domain DNS lookup failed: ' . $exception->getMessage());
            }

            $scan->update([
                'ip_address' => $ipAddress,
                'status' => 'completed',
                'malicious' => $malicious,
                'suspicious' => $suspicious,
                'harmless' => $harmless,
                'undetected' => $undetected,
                'risk_level' => $riskLevel,
                'dns_records' => $dnsRecords,
                'raw_result' => $response,
            ]);

            return response()->json([
                'message' => 'Domain berhasil dianalisis.',
                'result' => $scan,
            ]);

        } catch (Throwable $exception) {
            Log::error('Domain scan failed: ' . $exception->getMessage());

            $scan->update([
                'status' => 'failed',
                'error_message' => 'Pemindaian domain gagal. Silakan coba kembali.',
            ]);

            return response()->json([
                'message' => 'Gagal melakukan pemindaian domain.',
            ], 500);
        }
    }

    public function history()
    {
        $scans = DomainScan::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('scanner.domain-history', compact('scans'));
    }

    public function detail(DomainScan $scan)
    {
        abort_unless($scan->user_id === Auth::id(), 403);

        return view('scanner.domain-detail', compact('scan'));
    }
}