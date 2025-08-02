<?php

namespace SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use Omnipay\Common\Message\AbstractRequest;
use Omnipay\Common\Message\NotificationInterface;
use SerenityTechnologies\GhanaPayments\enums\NotificationStatus;
use Symfony\Component\HttpFoundation\Request as HttpRequest;


class MyGHPayNotification extends AbstractRequest implements NotificationInterface
{
    protected mixed $data;

    /**
     * Constructor
     */
    public function __construct(HttpRequest $request = null)
    {
        $this->httpRequest = $request ?: HttpRequest::createFromGlobals();
        $this->data = json_decode($this->httpRequest->getContent(), true);
        parent::__construct($this->httpRequest, $request);
    }

    /**
     * Get the raw data array for this message. The format of this varies from gateway to
     * gateway, but will usually be either an associative array, or a SimpleXMLElement.
     *
     * @return mixed
     */
    public function getData(): mixed
    {
        return $this->data;
    }

    /**
     * Send the request with specified data
     *
     * @param mixed $data The data to send
     * @return MyGHPayNotification
     */
    public function sendData($data): static
    {
        return $this;
    }

    /**
     * Get the transaction ID
     *
     * @return string|null
     */
    public function getTransactionReference(): ?string
    {
        if (isset($this->data['transactionReference'])) {
            return $this->data['transactionReference'];
        }

        return null;
    }

    /**
     * Get the session code
     *
     * @return string|null
     */
    public function getSessionCode(): ?string
    {
        if (isset($this->data['sessionCode'])) {
            return $this->data['sessionCode'];
        }

        return null;
    }

    /**
     * Was the transaction successful?
     *
     * @return string|null Transaction status, one of {@link NotificationInterface::STATUS_COMPLETED},
     * {@link NotificationInterface::STATUS_PENDING}, or {@link NotificationInterface::STATUS_FAILED}.
     */
    public function getTransactionStatus()
    {
        if (isset($this->data['status'])) {
            $status = NotificationStatus::tryFrom($this->data['status']);
            if ($status) {
                switch ($status) {
                    case NotificationStatus::COMPLETED:
                        return NotificationInterface::STATUS_COMPLETED;
                    case NotificationStatus::PENDING:
                        return NotificationInterface::STATUS_PENDING;
                    case NotificationStatus::FAILED:
                    case NotificationStatus::EXPIRED:
                        return NotificationInterface::STATUS_FAILED;
                }
            }
        }

        return null;
    }

    /**
     * Get the payment mode
     *
     * @return string|null
     */
    public function getPaymentMode(): ?string
    {
        if (isset($this->data['paymentMode'])) {
            return $this->data['paymentMode'];
        }

        return null;
    }

    /**
     * Get the payment details
     *
     * @return string|null
     */
    public function getPaymentDetails(): ?string
    {
        if (isset($this->data['paymentDetails'])) {
            return $this->data['paymentDetails'];
        }

        return null;
    }

    /**
     * Get the response message
     *
     * @return string|null
     */
    public function getMessage(): ?string
    {
        if (isset($this->data['message'])) {
            return $this->data['message'];
        }

        return null;
    }
}