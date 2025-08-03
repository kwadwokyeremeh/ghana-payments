<?php

namespace SerenityTechnologies\GhanaPayments;

use Illuminate\Support\ServiceProvider;
use Omnipay\Omnipay;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\MyGHPayCheckout;

class GhanaPaymentsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton('ghana-payments', function ($app) {
            $gateway = Omnipay::create(MyGHPayCheckout::class);

            $gateway->setUsername(config('ghana-payments.merchant_id'));
            $gateway->setPassword(config('ghana-payments.merchant_key'));

            return $gateway;
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/ghana-payments.php' => config_path('ghana-payments.php'),
        ], 'config');
    }
}