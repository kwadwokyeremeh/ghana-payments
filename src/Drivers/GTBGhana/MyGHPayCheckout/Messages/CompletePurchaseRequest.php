<?php

namespace SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use Omnipay\Common\Exception\InvalidRequestException;
use Omnipay\Common\Message\ResponseInterface;

class CompletePurchaseRequest extends AbstractRequest
{

    /**
     * @inheritDoc
     * @throws InvalidRequestException
     */
    public function getData()
    {
        $this->validate('sessionCode');

        return [
            'sessionCode' => $this->getSessionCode(),
        ];
    }

    /**
     * Send the request with specified data
     *
     * @param mixed $data The data to send
     * @return CompletePurchaseResponse|ResponseInterface
     */
    public function sendData($data): CompletePurchaseResponse|ResponseInterface
    {
        // First authenticate to get token
        $token = $this->getToken();
        if (!$token) {
            return $this->response = new CompletePurchaseResponse($this, [
                'statusCode' => 401,
                'status' => 'ERROR',
                'message' => 'Authentication failed',
            ]);
        }

        // Check session status
        $httpResponse = $this->httpClient->request(
            'GET',
            $this->getEndpoint() . '/Checkout/CheckSessionStatus/' . $data['sessionCode'],
            [
                'Content-Type' => 'application/json',
                'Authorization' => 'Bearer ' . $token,
            ]
        );

        $responseData = json_decode((string) $httpResponse->getBody(), true);

        return $this->response = new CompletePurchaseResponse($this, $responseData, $httpResponse->getStatusCode());
    }
}