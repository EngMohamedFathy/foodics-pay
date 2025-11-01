<?php
namespace App\Providers;

use App\Events\TransactionProcessed;
use App\Events\WebhookReceived;
use App\Listeners\ProcessWebhookListener;
use App\Listeners\UpdateClientBalanceListener;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    protected $listen = [
        WebhookReceived::class => [
            ProcessWebhookListener::class,
        ],
    ];

    public function boot(): void
    {
        //
    }

    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}
