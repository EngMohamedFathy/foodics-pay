<?php
namespace App\Listeners;

use App\Events\WebhookReceived;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class ProcessWebhookListener implements ShouldQueue
{
    public string $queue = 'webhooks';

    public function __construct()
    {

    }

    public function handle(WebhookReceived $event): void
    {
        Log::info('Webhook received event processed', [
            'bank_type' => $event->bankType,
            'transaction_count' => $event->transactionCount,
        ]);

        // logic here
        // ex: notifications, analytics, etc.
    }
}
