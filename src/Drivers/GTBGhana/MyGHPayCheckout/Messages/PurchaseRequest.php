<?php

namespace SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use Omnipay\Common\Exception\InvalidRequestException;
use Omnipay\Common\Message\ResponseInterface;

class PurchaseRequest extends AbstractRequest
{

    /**
     * @inheritDoc
     * @throws InvalidRequestException
     */
    public function getData()
    {
        $this->validate('amount', 'transactionReference', 'callbackUrl', 'returnUrl');

        $data = [
            'transactionReference' => $this->getTransactionReference(),
            'callbackUrl' => $this->getCallbackUrl(),
            'returnUrl' => $this->getReturnUrl(),
            'amount' => $this->getAmount(),
        ];

        if ($this->getTitle()) {
            $data['title'] = $this->getTitle();
        }

        if ($this->getDescription()) {
            $data['description'] = $this->getDescription();
        }

        if ($this->getPaymentItems()) {
            $data['paymentItems'] = $this->getPaymentItems();
        }

        return $data;
    }

    /**
     * Send the request with specified data
     *
     * @param mixed $data The data to send
     * @return PurchaseResponse|ResponseInterface
     */
    public function sendData($data): PurchaseResponse|ResponseInterface
    {
        // First authenticate to get token
        // from auth session
        $token = $this->getToken();
        if (!$token) {
            return $this->response = new PurchaseResponse($this, [
                'statusCode' => 401,
                'status' => 'ERROR',
                'message' => 'Authentication failed',
            ]);
        }

        // Now create session
        $httpResponse = $this->httpClient->request(
            'POST',
            $this->getEndpoint() . '/Checkout/CreateSession',
            [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ],
            json_encode($data)
        );

        $responseData = json_decode((string) $httpResponse->getBody(), true);

        return $this->response = new PurchaseResponse($this, $responseData, $httpResponse->getStatusCode());
    }

    /**
     * Get the title
     *
     * @return string|null
     */
    public function getTitle(): ?string
    {
        return $this->getParameter('title');
    }

    /**
     * Set the title
     *
     * @param string $value
     * @return $this
     */
    public function setTitle(string $value): static
    {
        return $this->setParameter('title', $value);
    }

    /**
     * Get the description
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->getParameter('description');
    }

    /**
     * Set the description
     *
     * @param string $value
     * @return $this
     */
    public function setDescription($value): static
    {
        return $this->setParameter('description', $value);
    }

    /**
     * Get the callback URL
     *
     * @return string|null
     */
    public function getCallbackUrl(): ?string
    {
        return $this->getParameter('callbackUrl');
    }

    /**
     * Set the callback URL
     *
     * @param string $value
     * @return $this
     */
    public function setCallbackUrl(string $value): static
    {
        return $this->setParameter('callbackUrl', $value);
    }

    /**
     * Get the return URL
     *
     * @return string|null
     */
    public function getReturnUrl(): ?string
    {
        return $this->getParameter('returnUrl');
    }

    /**
     * Set the return URL
     *
     * @param string $value
     * @return $this
     */
    public function setReturnUrl($value): static
    {
        return $this->setParameter('returnUrl', $value);
    }

    /**
     * Get payment items
     *
     * @return array|null
     */
    public function getPaymentItems(): ?array
    {
        return $this->getParameter('paymentItems');
    }

    /**
     * Set payment items
     *
     * @param array $value
     * @return $this
     */
    public function setPaymentItems(array $value): static
    {
        return $this->setParameter('paymentItems', $value);
    }
}