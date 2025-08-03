# MyGHPay Checkout Omnipay Implementation
This package provides an Omnipay implementation for the MyGHPay Checkout payment gateway, allowing you to integrate Ghanaian payment methods into your Laravel application.

### Features
1. **Authentication Management**: The package automatically handles authentication with the MyGHPay API, including token caching for one hour to minimize authentication requests.
2. **Payment Session Creation**: Create payment sessions with full support for itemized purchases.
3. **Payment Status Checking**: Check the status of payment sessions at any time.
4. **Callback Handling**: Process real-time payment status updates from MyGHPay.
5. **Environment Support**: Works with both test and live environments.


### Installation
Install the package via Composer:

`composer require serenity_technologies/ghana-payments`

Publish the configuration file:

`php artisan vendor:publish --provider="SerenityTechnologies\GhanaPayments\GhanaPaymentsServiceProvider" --tag="config"`


### Configuration
Add the following environment variables to your `.env` file:

```php
GHANA_PAY_MERCHANT_ID=your_merchant_username
GHANA_PAY_MERCHANT_KEY=your_merchant_password
GHANA_PAY_MERCHANT_SECRET=your_merchant_secret
GHANA_PAY_MERCHANT_URL=https://your-merchant-url.com
GHANA_PAY_CALLBACK_URL=https://your-merchant-url.com/callback
```

### Usage
Initialize the Gateway


```php
use Omnipay\Omnipay;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\MyGHPayCheckout;

$gateway = Omnipay::create(MyGHPayCheckout::class);
$gateway->setUsername(config('ghana-payments.merchant_id'));
$gateway->setPassword(config('ghana-payments.merchant_key'));
$gateway->setTestMode(true); // For testing environment
```

Or in Laravel, you can resolve it from the service container:
```php
$gateway = app('ghana-payments');
````

### Create a Payment Session
To initiate a payment, you need to create a purchase request:

```php
$response = $gateway->purchase([
    'amount' => '100.00',
    'transactionReference' => uniqid(), // Unique transaction reference
    'callbackUrl' => route('payment.callback'), // URL for payment status updates
    'returnUrl' => route('payment.return'), // URL to redirect user after payment
    'description' => 'Order #12345', // Optional description
    'title' => 'Store Purchase', // Optional title
    'paymentItems' => [ // Optional itemized list
        [
            'name' => 'Product 1',
            'description' => 'Product 1 description',
            'amount' => '50.00',
            'quantity' => 1
        ],
        [
            'name' => 'Product 2',
            'description' => 'Product 2 description',
            'amount' => '50.00',
            'quantity' => 1
        ]
    ]
])->send();

if ($response->isSuccessful()) {
    // Payment session created successfully
    echo "Transaction ID: " . $response->getTransactionReference() . "\n";
} elseif ($response->isRedirect()) {
    // Redirect to offsite payment gateway
    $response->redirect();
} else {
    // Payment failed
    echo "Error: " . $response->getMessage();
}
```

### Handle Callbacks
MyGHPay will send callbacks to your callbackUrl to notify you of payment status changes. You can handle these in your callback controller:

```php
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\MyGHPayNotification;

public function handleCallback(Request $request)
{
    $notification = new MyGHPayNotification($request);
    
    $transactionReference = $notification->getTransactionReference();
    $status = $notification->getTransactionStatus();
    $message = $notification->getMessage();
    
    switch ($status) {
        case \Omnipay\Common\Message\NotificationInterface::STATUS_COMPLETED:
            // Payment was successful
            // Update your order status
            break;
        case \Omnipay\Common\Message\NotificationInterface::STATUS_PENDING:
            // Payment is pending
            // Wait for another callback
            break;
        case \Omnipay\Common\Message\NotificationInterface::STATUS_FAILED:
            // Payment failed or was cancelled
            // Update your order status accordingly
            break;
    }
    
    // Always return a 200 response to acknowledge the callback
    return response('OK', 200);
}

```

### Check Payment Status
You can manually check the status of a payment session:
```php
$response = $gateway->completePurchase([
    'sessionCode' => $transactionReference, // The session code from the purchase response
])->send();

if ($response->isSuccessful()) {
    // Payment completed successfully
    echo "Payment successful!";
} elseif ($response->isPending()) {
    // Payment is still pending
    echo "Payment pending";
} elseif ($response->isCancelled()) {
    // Payment was cancelled or failed
    echo "Payment failed or cancelled";
}
```

 
### Testing
For testing, set the gateway to test mode:
```php
$gateway->setTestMode(true);
```
The package includes a test suite that you can run to verify the functionality of the package. To run the tests, execute the following command in your terminal:
`php vendor/bin/phpunit`

This will use the test endpoint: https://testbed.gtbghana.com/MyghpayCheckoutApi/api
For production, ensure test mode is disabled (default):
```php
$gateway->setTestMode(false);
```

This will use the live endpoint: https://client.myghpay.com/myghpaycheckoutapi/api

### Security
+ Authentication tokens are cached securely using Laravel's cache system
+ Tokens are automatically refreshed when they expire
+ All communication with the MyGHPay API is done over HTTPS
+ Sensitive configuration values should be stored in environment variables


### Troubleshooting
If you encounter issues:
1. Ensure your merchant credentials are correct
2. Check that your callback URL is publicly accessible
3. Verify that your server can make outbound HTTPS requests
4. Confirm that your cache system is working properly
For any authentication issues, the package will automatically attempt to re-authenticate and obtain a new token.