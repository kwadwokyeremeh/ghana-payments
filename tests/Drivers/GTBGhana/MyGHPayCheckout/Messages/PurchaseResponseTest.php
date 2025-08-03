<?php

namespace SerenityTechnologies\GhanaPayments\Tests\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\PurchaseResponse;


class PurchaseResponseTest extends TestCase
{
    /**
     * @throws Exception
     */
    public function testIsSuccessfulReturnsTrueForSuccessfulResponse()
    {
        $request = $this->createMock(\SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\PurchaseRequest::class);

        $data = [
            'statusCode' => 201,
            'status' => 'SUCCESS',
            'message' => 'Session created successfully',
            'payload' => [
                'redirectUrl' => 'https://example.com/redirect/12345',
                'session' => '12345'
            ]
        ];

        $response = new PurchaseResponse($request, $data, 201);

        $this->assertTrue($response->isSuccessful());
    }

    public function testIsSuccessfulReturnsFalseForFailedResponse()
    {
        $request = $this->createMock(\SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\PurchaseRequest::class);

        $data = [
            'statusCode' => 400,
            'status' => 'ERROR',
            'message' => 'Bad request'
        ];

        $response = new PurchaseResponse($request, $data, 400);

        $this->assertFalse($response->isSuccessful());
    }

    public function testIsRedirectReturnsTrueWhenRedirectUrlExists()
    {
        $request = $this->createMock(\SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\PurchaseRequest::class);

        $data = [
            'statusCode' => 201,
            'status' => 'SUCCESS',
            'message' => 'Session created successfully',
            'payload' => [
                'redirectUrl' => 'https://example.com/redirect/12345',
                'session' => '12345'
            ]
        ];

        $response = new PurchaseResponse($request, $data, 201);

        $this->assertTrue($response->isRedirect());
        $this->assertEquals('https://example.com/redirect/12345', $response->getRedirectUrl());
    }

    public function testGetTransactionReferenceReturnsSession()
    {
        $request = $this->createMock(\SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\PurchaseRequest::class);

        $data = [
            'statusCode' => 201,
            'status' => 'SUCCESS',
            'payload' => [
                'session' => 'session_12345'
            ]
        ];

        $response = new PurchaseResponse($request, $data, 201);

        $this->assertEquals('session_12345', $response->getTransactionReference());
    }
}