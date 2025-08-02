<?php

namespace SerenityTechnologies\GhanaPayments;

use Illuminate\Contracts\Support\DeferrableProvider;
use Illuminate\Support\ServiceProvider;
use Omnipay\Omnipay;

class GhanaPaymentsServiceProvider extends ServiceProvider implements DeferrableProvider
{
    public function register(): void
    {
        $this->app->singleton('ghana-payments', function ($app) {
            $gateway = Omnipay::create('GTBGhana_MyGHPayCheckout');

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