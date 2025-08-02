<?php

namespace SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use Omnipay\Common\Message\AbstractRequest as BaseAbstractRequest;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\AuthSession;

abstract class AbstractRequest extends BaseAbstractRequest
{
    /**
     * @inheritDoc
     */
    protected string $liveEndpoint = 'https://client.myghpay.com/myghpaycheckoutapi/api';
    protected string $testEndpoint = 'https://testbed.gtbghana.com/MyghpayCheckoutApi/api';
    protected ?AuthSession $authSession = null;

    /**
     * Get the API endpoint URL
     *
     * @return string
     */
    public function getEndpoint(): string
    {
        if ($this->getTestMode()) {
            return $this->testEndpoint;
        }

        return $this->liveEndpoint;
    }

    /**
     * Get the AuthSession instance
     *
     * @return AuthSession
     */
    public function getAuthSession(): AuthSession
    {
        if ($this->authSession === null) {
            $this->authSession = new AuthSession(
                $this->httpClient,
                $this->httpRequest,
                $this->getUsername(),
                $this->getPassword(),
                $this->getEndpoint()
            );
        }

        return $this->authSession;
    }
    /**
     * Get the API token
     *
     * @return string|null
     */
    public function getToken(): ?string
    {
        return $this->getAuthSession()->getToken();
    }

    /**
     * Get the username
     *
     * @return string|null
     */
    public function getUsername(): ?string
    {
        return $this->getParameter('username');
    }

    /**
     * Set the username
     *
     * @param string $value
     * @return $this
     */
    public function setUsername(string $value): static
    {
        return $this->setParameter('username', $value);
    }

    /**
     * Get the password
     *
     * @return string|null
     */
    public function getPassword(): ?string
    {
        return $this->getParameter('password');
    }

    /**
     * Set the password
     *
     * @param string $value
     * @return $this
     */
    public function setPassword(string $value): static
    {
        return $this->setParameter('password', $value);
    }

    /**
     * Get the transaction reference
     *
     * @return string|null
     */
    public function getTransactionReference(): ?string
    {
        return $this->getParameter('transactionReference');
    }

    /**
     * Set the transaction reference
     *
     * @param string $value
     * @return $this
     */
    public function setTransactionReference($value): static
    {
        return $this->setParameter('transactionReference', $value);
    }

    /**
     * Get the session code
     *
     * @return string|null
     */
    public function getSessionCode(): ?string
    {
        return $this->getParameter('sessionCode');
    }

    /**
     * Set the session code
     *
     * @param string $value
     * @return $this
     */
    public function setSessionCode(string $value): static
    {
        return $this->setParameter('sessionCode', $value);
    }

    /**
     * Get HTTP headers
     *
     * @return array
     */
    protected function getHeaders(): array
    {
        $headers = [
            'Content-Type' => 'application/json',
        ];

        if ($this->getToken()) {
            $headers['Authorization'] = 'Bearer ' . $this->getToken();
        }

        return $headers;
    }
}