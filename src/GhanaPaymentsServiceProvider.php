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
            $driver = config('ghana-payments.default', 'myghpay');
            $config = config('ghana-payments.drivers.' . $driver, []);

            $gateway = match($driver) {
                'myghpay' => Omnipay::create(MyGHPayCheckout::class),
                default => Omnipay::create(MyGHPayCheckout::class), // fallback to default
            };

            // Apply configuration to the gateway
            if ($gateway instanceof \SerenityTechnologies\GhanaPayments\Drivers\DriverInterface) {
                $gateway->setConfig($config);
            } else if ($driver === 'myghpay') {
                $gateway->setUsername($config['merchant_id'] ?? config('ghana-payments.merchant_id'));
                $gateway->setPassword($config['merchant_key'] ?? config('ghana-payments.merchant_key'));
            }
            return $gateway;
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__ . '/../config/ghana-payments.php' => config_path('ghana-payments.php'),
        ], 'config');

        // Register the facade alias
//        if ($this->app->runningInConsole() === false) {
//            $this->app->booting(function () {
//                $loader = \Illuminate\Foundation\AliasLoader::getInstance();
//                $loader->alias('GhanaPayments', \SerenityTechnologies\GhanaPayments\Facades\GhanaPayments::class);
//            });
//        }
    }
}