<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FileScan extends Model
{
    protected $fillable = [
        'user_id',
        'file_name',
        'file_path',
        'file_hash',
        'file_size',
        'mime_type',
        'status',
        'malicious',
        'suspicious',
        'harmless',
        'undetected',
        'risk_level',
        'analysis_id',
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
