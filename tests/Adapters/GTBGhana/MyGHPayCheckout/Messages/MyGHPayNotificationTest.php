<?php

namespace SerenityTechnologies\GhanaPayments\Tests\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use PHPUnit\Framework\TestCase;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\MyGHPayNotification;
use Symfony\Component\HttpFoundation\Request as HttpRequest;


class MyGHPayNotificationTest extends TestCase
{
    public function testGetTransactionReferenceReturnsTransactionReference()
    {
        $httpRequest = $this->createMock(HttpRequest::class);
        $httpRequest->method('getContent')->willReturn(
            json_encode([
                'transactionReference' => 'txn_12345',
                'status' => 'COMPLETED'
            ])
        );

        $notification = new MyGHPayNotification($httpRequest);

        $this->assertEquals('txn_12345', $notification->getTransactionReference());
    }

    public function testGetTransactionStatusReturnsCompletedStatus()
    {
        $httpRequest = $this->createMock(HttpRequest::class);
        $httpRequest->method('getContent')->willReturn(
            json_encode([
                'status' => 'COMPLETED',
                'transactionReference' => 'txn_12345'
            ])
        );

        $notification = new MyGHPayNotification($httpRequest);

        $this->assertEquals(
            \Omnipay\Common\Message\NotificationInterface::STATUS_COMPLETED,
            $notification->getTransactionStatus()
        );
    }

    public function testGetTransactionStatusReturnsPendingStatus()
    {
        $httpRequest = $this->createMock(HttpRequest::class);
        $httpRequest->method('getContent')->willReturn(
            json_encode([
                'status' => 'PENDING',
                'transactionReference' => 'txn_12345'
            ])
        );

        $notification = new MyGHPayNotification($httpRequest);

        $this->assertEquals(
            \Omnipay\Common\Message\NotificationInterface::STATUS_PENDING,
            $notification->getTransactionStatus()
        );
    }

    public function testGetTransactionStatusReturnsFailedStatusForFailed()
    {
        $httpRequest = $this->createMock(HttpRequest::class);
        $httpRequest->method('getContent')->willReturn(
            json_encode([
                'status' => 'FAILED',
                'transactionReference' => 'txn_12345'
            ])
        );

        $notification = new MyGHPayNotification($httpRequest);

        $this->assertEquals(
            \Omnipay\Common\Message\NotificationInterface::STATUS_FAILED,
            $notification->getTransactionStatus()
        );
    }

    public function testGetTransactionStatusReturnsFailedStatusForExpired()
    {
        $httpRequest = $this->createMock(HttpRequest::class);
        $httpRequest->method('getContent')->willReturn(
            json_encode([
                'status' => 'EXPIRED',
                'transactionReference' => 'txn_12345'
            ])
        );

        $notification = new MyGHPayNotification($httpRequest);

        $this->assertEquals(
            \Omnipay\Common\Message\NotificationInterface::STATUS_FAILED,
            $notification->getTransactionStatus()
        );
    }

    public function testGetMessageReturnsMessage()
    {
        $httpRequest = $this->createMock(HttpRequest::class);
        $httpRequest->method('getContent')->willReturn(
            json_encode([
                'status' => 'COMPLETED',
                'transactionReference' => 'txn_12345',
                'message' => 'Transaction Successful'
            ])
        );

        $notification = new MyGHPayNotification($httpRequest);

        $this->assertEquals('Transaction Successful', $notification->getMessage());
    }
}