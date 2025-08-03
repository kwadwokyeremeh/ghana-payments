<?php

namespace SerenityTechnologies\GhanaPayments\Tests\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use Omnipay\Common\Exception\InvalidRequestException;
use Omnipay\Common\Http\ClientInterface;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\CompletePurchaseRequest;
use Symfony\Component\HttpFoundation\Request as HttpRequest;


class CompletePurchaseRequestTest extends TestCase
{
    protected ClientInterface|\PHPUnit\Framework\MockObject\MockObject $httpClient;
    protected HttpRequest|\PHPUnit\Framework\MockObject\MockObject $httpRequest;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->httpRequest = $this->createMock(HttpRequest::class);
    }

    /**
     * @throws InvalidRequestException
     */
    public function testGetDataReturnsValidData()
    {
        $request = new CompletePurchaseRequest($this->httpClient, $this->httpRequest);
        $request->initialize([
            'sessionCode' => 'session_12345'
        ]);

        $data = $request->getData();

        $this->assertArrayHasKey('sessionCode', $data);
        $this->assertEquals('session_12345', $data['sessionCode']);
    }

    public function testValidationFailsWhenSessionCodeMissing()
    {
        $this->expectException(\Omnipay\Common\Exception\InvalidRequestException::class);

        $request = new CompletePurchaseRequest($this->httpClient, $this->httpRequest);
        $request->initialize([
            // Missing sessionCode
        ]);

        $request->getData();
    }
}