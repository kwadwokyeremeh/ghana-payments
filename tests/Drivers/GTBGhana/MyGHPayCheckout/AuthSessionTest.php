<?php

namespace SerenityTechnologies\GhanaPayments\Tests\Drivers\GTBGhana\MyGHPayCheckout;

use Illuminate\Support\Facades\Cache;
use Omnipay\Common\Http\ClientInterface;
use PHPUnit\Framework\MockObject\Exception;
use PHPUnit\Framework\TestCase;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\AuthSession;
use Symfony\Component\HttpFoundation\Request as HttpRequest;


class AuthSessionTest extends TestCase
{
    protected ClientInterface|\PHPUnit\Framework\MockObject\MockObject $httpClient;
    protected HttpRequest|\PHPUnit\Framework\MockObject\MockObject $httpRequest;
    protected string $username;
    protected string $password;
    protected string $endpoint;

    /**
     * @throws Exception
     */
    protected function setUp(): void
    {
        $this->httpClient = $this->createMock(ClientInterface::class);
        $this->httpRequest = $this->createMock(HttpRequest::class);
        $this->username = 'testuser';
        $this->password = 'testpass';
        $this->endpoint = 'https://testbed.gtbghana.com/MyghpayCheckoutApi/api';
    }

    public function testGetTokenReturnsNewTokenWhenNoCachedTokenExists()
    {
        // Clear cache
        Cache::forget('myghpay_token_' . md5($this->username));

        // Mock HTTP response for authentication
        $response = $this->createMock(\Psr\Http\Message\ResponseInterface::class);
        $response->method('getBody')->willReturn(
            json_encode([
                'payload' => [
                    'token' => 'test_token_123'
                ]
            ])
        );

        $this->httpClient->expects($this->once())
            ->method('request')
            ->with(
                'POST',
                $this->endpoint . '/Auth/Login',
                ['Content-Type' => 'application/json'],
                json_encode([
                    'userName' => $this->username,
                    'password' => $this->password,
                ])
            )
            ->willReturn($response);

        $authSession = new AuthSession(
            $this->httpClient,
            $this->httpRequest,
            $this->username,
            $this->password,
            $this->endpoint
        );

        $token = $authSession->getToken();

        $this->assertEquals('test_token_123', $token);
    }

    public function testGetTokenReturnsCachedTokenWhenValid()
    {
        // Set up cache with valid token
        $cacheKey = 'myghpay_token_' . md5($this->username);
        Cache::put($cacheKey, [
            'token' => 'cached_token_123',
            'expires_at' => time() + 3600,
            'cached_at' => time()
        ], 3600);

        // Expect no HTTP calls since we're using cached token
        $this->httpClient->expects($this->never())
            ->method('request');

        $authSession = new AuthSession(
            $this->httpClient,
            $this->httpRequest,
            $this->username,
            $this->password,
            $this->endpoint
        );

        $token = $authSession->getToken();

        $this->assertEquals('cached_token_123', $token);
    }

    public function testGetTokenRequestsNewTokenWhenCachedTokenExpired()
    {
        // Set up cache with expired token
        $cacheKey = 'myghpay_token_' . md5($this->username);
        Cache::put($cacheKey, [
            'token' => 'expired_token_123',
            'expires_at' => time() - 3600, // Expired an hour ago
            'cached_at' => time() - 7200
        ], 3600);

        // Mock HTTP response for authentication
        $response = $this->createMock(\Psr\Http\Message\ResponseInterface::class);
        $response->method('getBody')->willReturn(
            json_encode([
                'payload' => [
                    'token' => 'new_token_456'
                ]
            ])
        );

        $this->httpClient->expects($this->once())
            ->method('request')
            ->willReturn($response);

        $authSession = new AuthSession(
            $this->httpClient,
            $this->httpRequest,
            $this->username,
            $this->password,
            $this->endpoint
        );

        $token = $authSession->getToken();

        $this->assertEquals('new_token_456', $token);
    }
}