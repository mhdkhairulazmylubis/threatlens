<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DomainScan extends Model
{
    protected $fillable = [
        'user_id',
        'domain',
        'ip_address',
        'status',
        'malicious',
        'suspicious',
        'harmless',
        'undetected',
        'risk_level',
        'dns_records',
        'raw_result',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'dns_records' => 'array',
            'raw_result' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}