<?php

namespace SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout;

use Illuminate\Support\Facades\Cache;
use Omnipay\Common\Http\ClientInterface;
use Symfony\Component\HttpFoundation\Request as HttpRequest;

class AuthSession
{
    protected ClientInterface $httpClient;
    protected HttpRequest $httpRequest;
    protected string $username;
    protected string $password;
    protected string $endpoint;
    protected ?string $token = null;
    protected ?int $tokenExpiry = null;

    public function __construct(
        ClientInterface $httpClient,
        HttpRequest $httpRequest,
        string $username,
        string $password,
        string $endpoint
    ) {
        $this->httpClient = $httpClient;
        $this->httpRequest = $httpRequest;
        $this->username = $username;
        $this->password = $password;
        $this->endpoint = $endpoint;
    }

    /**
     * Get a valid authentication token, reusing existing ones when possible
     *
     * @return string|null
     */
    public function getToken(): ?string
    {
        // Check if we have a valid token
        if ($this->hasValidToken()) {
            return $this->token;
        }

        // Try to get token from cache
        $cachedToken = $this->getCachedToken();
        if ($cachedToken) {
            $this->token = $cachedToken;
            $this->tokenExpiry = time() + 3300; // 55 minutes from now (5 min buffer)
            return $this->token;
        }

        // Request a new token
        $newToken = $this->requestNewToken();
        if ($newToken) {
            $this->token = $newToken;
            $this->tokenExpiry = time() + 3300; // 55 minutes from now (5 min buffer)
            $this->cacheToken($newToken);
            return $this->token;
        }

        return null;
    }

    /**
     * Check if we have a valid token in memory
     *
     * @return bool
     */
    protected function hasValidToken(): bool
    {
        return $this->token && $this->tokenExpiry && time() < $this->tokenExpiry;
    }

    /**
     * Get cached token from Laravel cache
     *
     * @return string|null
     */
    protected function getCachedToken(): ?string
    {
        $cacheKey = $this->getCacheKey();
        $cachedData = Cache::get($cacheKey);

        if ($cachedData && isset($cachedData['token']) && isset($cachedData['expires_at'])) {
            // Check if token is still valid (with 5 min buffer)
            if ($cachedData['expires_at'] > (time() + 300)) {
                return $cachedData['token'];
            }
        }

        return null;
    }

    /**
     * Cache token to Laravel cache
     *
     * @param string $token
     * @return void
     */
    protected function cacheToken(string $token): void
    {
        $cacheKey = $this->getCacheKey();
        $cacheData = [
            'token' => $token,
            'expires_at' => time() + 3300, // Expire 5 minutes early to be safe
            'cached_at' => time(),
        ];

        // Cache for 55 minutes (with 5 min buffer before actual expiry)
        Cache::put($cacheKey, $cacheData, 3300);
    }

    /**
     * Get cache key
     *
     * @return string
     */
    protected function getCacheKey(): string
    {
        return 'myghpay_token_' . md5($this->username);
    }

    /**
     * Request a new authentication token from the API
     *
     * @return string|null
     */
    protected function requestNewToken(): ?string
    {
        try {
            $httpResponse = $this->httpClient->request(
                'POST',
                $this->endpoint . '/Auth/Login',
                ['Content-Type' => 'application/json'],
                json_encode([
                    'userName' => $this->username,
                    'password' => $this->password,
                ])
            );

            $data = json_decode((string) $httpResponse->getBody(), true);

            if (isset($data['payload']['token'])) {
                return $data['payload']['token'];
            }
        } catch (\Exception $e) {
            report($e);
            return null;
        }

        return null;
    }
}