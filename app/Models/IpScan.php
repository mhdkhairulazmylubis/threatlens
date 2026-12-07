<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IpScan extends Model
{
    protected $fillable = [
        'user_id',
        'ip_address',
        'status',
        'malicious',
        'suspicious',
        'harmless',
        'undetected',
        'risk_level',
        'raw_result',
        'error_message',
    ];

    protected function casts(): array
    {
        return [
            'raw_result' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
