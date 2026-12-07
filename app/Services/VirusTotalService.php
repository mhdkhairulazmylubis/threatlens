<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;
use InvalidArgumentException;

class VirusTotalService
{
    private string $baseUrl = 'https://www.virustotal.com/api/v3';

    private function client()
    {
        $apiKey = config('services.virustotal.key');

        if (empty($apiKey)) {
            throw new \RuntimeException('VirusTotal API key belum dikonfigurasi.');
        }

        return \Illuminate\Support\Facades\Http::baseUrl(
            'https://www.virustotal.com/api/v3'
        )
            ->acceptJson()
            ->withHeaders([
                'x-apikey' => $apiKey,
            ])
            ->timeout(30);
    }

    // Mengirim URL untuk dianalisis
    public function scanUrl(string $url): array
    {
        $response = $this->client()
            ->asForm()
            ->post($this->baseUrl . '/urls', [
                'url' => $url,
            ]);

        $response->throw();

        return $response->json();
    }

    // Mengambil hasil analisis berdasarkan Analysis ID
    public function getAnalysis(string $analysisId): array
    {
        $response = $this->client()
            ->get($this->baseUrl . '/analyses/' . $analysisId);

        $response->throw();

        return $response->json();
    }

    // Mengambil laporan IP
    public function getIpReport(string $ip): array
    {
        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            throw new InvalidArgumentException(
                'Alamat IP tidak valid.'
            );
        }

        return $this->client()
            ->get($this->baseUrl . '/ip_addresses/' . $ip)
            ->throw()
            ->json();
    }

    // Mengambil laporan file berdasarkan SHA-256
    public function getFileReport(string $sha256): array
    {
        if (!preg_match('/\A[a-fA-F0-9]{64}\z/', $sha256)) {
            throw new InvalidArgumentException(
                'SHA-256 file tidak valid.'
            );
        }
        

        return $this->client()
            ->get($this->baseUrl . '/files/' . strtolower($sha256))
            ->throw()
            ->json();
    }
    
        public function getDomainReport(string $domain): array
    {
        $domain = strtolower(trim($domain));

        if (! preg_match('/^(?=.{1,253}$)(?:[a-z0-9](?:[a-z0-9-]{0,61}[a-z0-9])?\.)+[a-z]{2,}$/', $domain)) {
            throw new \InvalidArgumentException('Format domain tidak valid.');
        }

        $response = $this->client()
            ->get('/domains/' . $domain);

        $response->throw();

        return $response->json();
    }
    
    // Mengirim file ke VirusTotal setelah pengguna menyetujui
    public function uploadFile(
        string $fileContents,
        string $fileName
    ): array {
        if ($fileContents === '') {
            throw new InvalidArgumentException(
                'Isi file kosong atau tidak dapat dibaca.'
            );
        }

        return $this->client()
            ->attach('file', $fileContents, basename($fileName))
            ->post($this->baseUrl . '/files')
            ->throw()
            ->json();
    }
}
