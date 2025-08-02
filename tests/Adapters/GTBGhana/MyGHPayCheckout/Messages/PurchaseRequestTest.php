<?php

namespace SerenityTechnologies\GhanaPayments\Tests\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use PHPUnit\Framework\TestCase;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\PurchaseRequest;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\PurchaseResponse;
use Omnipay\Common\Http\ClientInterface;
use Symfony\Component\HttpFoundation\Request as HttpRequest;


class PurchaseRequestTest extends TestCase
{
    protected ClientInterface|\PHPUnit\Framework\MockObject\MockObject $httpClient;
    protected HttpRequest|\PHPUnit\Framework\MockObject\MockObject $httpRequest;

    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->httpRequest = $this->createMock(HttpRequest::class);
    }

    public function testGetDataReturnsValidData()
    {
        $request = new PurchaseRequest($this->httpClient, $this->httpRequest);
        $request->initialize([
            'amount' => '100.00',
            'transactionReference' => 'txn_123456',
            'callbackUrl' => 'https://example.com/callback',
            'returnUrl' => 'https://example.com/return',
            'description' => 'Test payment',
            'title' => 'Test Purchase',
        ]);

        $data = $request->getData();

        $this->assertArrayHasKey('amount', $data);
        $this->assertArrayHasKey('transactionReference', $data);
        $this->assertArrayHasKey('callbackUrl', $data);
        $this->assertArrayHasKey('returnUrl', $data);
        $this->assertArrayHasKey('description', $data);
        $this->assertArrayHasKey('title', $data);

        $this->assertEquals('100.00', $data['amount']);
        $this->assertEquals('txn_123456', $data['transactionReference']);
        $this->assertEquals('https://example.com/callback', $data['callbackUrl']);
        $this->assertEquals('https://example.com/return', $data['returnUrl']);
        $this->assertEquals('Test payment', $data['description']);
        $this->assertEquals('Test Purchase', $data['title']);
    }

    public function testGetDataWithPaymentItems()
    {
        $request = new PurchaseRequest($this->httpClient, $this->httpRequest);
        $request->initialize([
            'amount' => '100.00',
            'transactionReference' => 'txn_123456',
            'callbackUrl' => 'https://example.com/callback',
            'returnUrl' => 'https://example.com/return',
            'paymentItems' => [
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
        ]);

        $data = $request->getData();

        $this->assertArrayHasKey('paymentItems', $data);
        $this->assertCount(2, $data['paymentItems']);
        $this->assertEquals('Product 1', $data['paymentItems'][0]['name']);
        $this->assertEquals('Product 2', $data['paymentItems'][1]['name']);
    }

    public function testValidationFailsWhenRequiredFieldsMissing()
    {
        $this->expectException(\Omnipay\Common\Exception\InvalidRequestException::class);

        $request = new PurchaseRequest($this->httpClient, $this->httpRequest);
        $request->initialize([
            // Missing required fields
        ]);

        $request->getData();
    }
}