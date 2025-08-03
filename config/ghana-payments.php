<?php declare(strict_types=1);

return [
    /*
    |--------------------------------------------------------------------------
    | Default Payment Driver
    |--------------------------------------------------------------------------
    |
    | This option controls the default driver that will be used for payments.
    | You can switch this to any of the drivers defined in the "drivers" array.
    |
    */
    'default' => env('GHANA_PAY_DRIVER', 'myghpay'),

    /*
    |--------------------------------------------------------------------------
    | Payment Drivers
    |--------------------------------------------------------------------------
    |
    | Here you may configure the driver information for each payment provider
    | that is used by your application. Multiple drivers can be configured.
    |
    */
    'drivers' => [
        'myghpay' => [
            'merchant_id' => env('GHANA_PAY_MERCHANT_ID'),
            'merchant_key' => env('GHANA_PAY_MERCHANT_KEY'),
            'merchant_secret' => env('GHANA_PAY_MERCHANT_SECRET'),
            'merchant_url' => env('GHANA_PAY_MERCHANT_URL'),
            'merchant_callback_url' => env('GHANA_PAY_CALLBACK_URL'),
            'test_mode' => env('GHANA_PAY_TEST_MODE', false),
        ],

        // Example for a future driver
        'example_driver' => [
            'api_key' => env('EXAMPLE_DRIVER_API_KEY'),
            'secret_key' => env('EXAMPLE_DRIVER_SECRET_KEY'),
            'test_mode' => env('EXAMPLE_DRIVER_TEST_MODE', false),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Fallback Configuration
    |--------------------------------------------------------------------------
    |
    | These are fallback values for backward compatibility.
    |
    */
    'merchant_id' => env('GHANA_PAY_MERCHANT_ID'),
    'merchant_key' => env('GHANA_PAY_MERCHANT_KEY'),
    'merchant_secret' => env('GHANA_PAY_MERCHANT_SECRET'),
    'merchant_url' => env('GHANA_PAY_MERCHANT_URL'),
    'merchant_callback_url' => env('GHANA_PAY_CALLBACK_URL'),
];