<?php

namespace SerenityTechnologies\GhanaPayments\Tests\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\CompletePurchaseRequest;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\CompletePurchaseResponse;


class CompletePurchaseResponseTest extends TestCase
{
    /**
     * @throws Exception
     */
    public function testIsSuccessfulReturnsTrueForCompletedStatus()
    {
        $request = $this->createMock(CompletePurchaseRequest::class);

        $data = [
            'status' => 'COMPLETED',
            'message' => 'Transaction Successful'
        ];

        $response = new CompletePurchaseResponse($request, $data);

        $this->assertTrue($response->isSuccessful());
    }

    public function testIsPendingReturnsTrueForPendingStatus()
    {
        $request = $this->createMock(CompletePurchaseRequest::class);

        $data = [
            'status' => 'PENDING',
            'message' => 'Transaction pending'
        ];

        $response = new CompletePurchaseResponse($request, $data);

        $this->assertTrue($response->isPending());
        $this->assertFalse($response->isSuccessful());
    }

    public function testIsExpiredReturnsTrueForExpiredStatus()
    {
        $request = $this->createMock(CompletePurchaseRequest::class);

        $data = [
            'status' => 'EXPIRED',
            'message' => 'Session expired'
        ];

        $response = new CompletePurchaseResponse($request, $data);

        $this->assertTrue($response->isExpired());
    }

    public function testIsCancelledReturnsTrueForFailedOrExpiredStatus()
    {
        $request = $this->createMock(CompletePurchaseRequest::class);

        $data = [
            'status' => 'FAILED',
            'message' => 'Transaction failed'
        ];

        $response = new CompletePurchaseResponse($request, $data);

        $this->assertTrue($response->isCancelled());

        // Test with expired status as well
        $data2 = [
            'status' => 'EXPIRED',
            'message' => 'Session expired'
        ];

        $response2 = new CompletePurchaseResponse($request, $data2);

        $this->assertTrue($response2->isCancelled());
    }

    public function testGetTransactionReferenceReturnsSessionCode()
    {
        $request = $this->createMock(CompletePurchaseRequest::class);
        $request->method('getSessionCode')->willReturn('session_12345');

        $data = [
            'status' => 'COMPLETED'
        ];

        $response = new CompletePurchaseResponse($request, $data);

        $this->assertEquals('session_12345', $response->getTransactionReference());
    }
}