<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WebhookLog extends Model
{
    use HasFactory;

    const STATUS_PROCESSING = 'processing';
    const STATUS_QUEUED = 'queued';
    const STATUS_FAILED = 'failed';
    const STATUS_PROCESSED = 'processed';

    protected $fillable = [
        'bank_type',
        'payload',
        'status',
        'processed_count',
        'duplicate_count',
        'error_message',
    ];

    protected $casts = [
        'payload' => 'string',
    ];
}
