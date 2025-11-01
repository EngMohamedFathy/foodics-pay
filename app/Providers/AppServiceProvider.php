<?php

namespace App\Providers;

use App\Builders\PaymentXmlBuilder;
use App\Contracts\PaymentXmlBuilderInterface;
use App\Parsers\AcmeBankParser;
use App\Services\PaymentXmlService;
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
        $this->app->singleton(PaymentXmlService::class);

        // Register XML builder
        $this->app->bind(PaymentXmlBuilderInterface::class, PaymentXmlBuilder::class);

    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        //
    }
}
