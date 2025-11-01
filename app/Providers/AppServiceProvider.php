<?php

namespace App\Providers;

use App\Parsers\AcmeBankParser;
use Illuminate\Support\ServiceProvider;
use App\Contracts\BankWebhookParserInterface;
use App\Parsers\FoodicsBankParser;
use App\Services\WebhookProcessingService;
use Illuminate\Support\Collection;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Register bank parsers
        $this->app->bind(BankWebhookParserInterface::class, function ($app) {
            return new Collection([
                $app->make(FoodicsBankParser::class),
                $app->make(AcmeBankParser::class),
            ]);
        });

        // Register services
        $this->app->singleton(WebhookProcessingService::class, function ($app) {
            $parsers = $app->make(BankWebhookParserInterface::class);
            return new WebhookProcessingService($parsers);
        });

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
