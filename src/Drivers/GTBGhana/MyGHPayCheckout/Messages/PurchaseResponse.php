<?php

namespace SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\RedirectResponseInterface;
use SerenityTechnologies\GhanaPayments\enums\TransactionStatus;

class PurchaseResponse extends AbstractResponse implements RedirectResponseInterface
{

    protected mixed $statusCode;

    public function __construct(PurchaseRequest $request, $data, $statusCode = 200)
    {
        parent::__construct($request, $data);
        $this->request = $request;
        $this->data = $data;
        $this->statusCode = $statusCode;
    }

    /**
     * Is the response successful?
     *
     * @return boolean
     */
    public function isSuccessful(): bool
    {
        if (isset($this->data['statusCode']) && $this->data['statusCode'] == 201 && isset($this->data['status'])) {
            $status = TransactionStatus::tryFrom($this->data['status']);
            return $status === TransactionStatus::SUCCESS;
        }

        return false;
    }

    /**
     * Does the response require a redirect?
     *
     * @return boolean
     */
    public function isRedirect(): bool
    {
        return $this->isSuccessful() && isset($this->data['payload']['redirectUrl']);
    }

    /**
     * Gets the redirect target url.
     *
     * @return string|null
     */
    public function getRedirectUrl(): ?string
    {
        if ($this->isRedirect()) {
            return $this->data['payload']['redirectUrl'];
        }

        return null;
    }

    /**
     * Get the transaction reference
     *
     * @return string|null
     */
    public function getTransactionReference(): ?string
    {
        if (isset($this->data['payload']['session'])) {
            return $this->data['payload']['session'];
        }

        return null;
    }

    /**
     * Get the redirect method
     *
     * @return string
     */
    public function getRedirectMethod(): string
    {
        return 'GET';
    }

    /**
     * Get the redirect data
     *
     * @return array|null
     */
    public function getRedirectData(): ?array
    {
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

    /**
     * Get the session code
     *
     * @return string|null
     */
    public function getSessionCode(): ?string
    {
        if (isset($this->data['payload']['session'])) {
            return $this->data['payload']['session'];
        }

        return null;
    }


    /**
     * Get the transaction status
     *
     * @return string|null
     */
    public function getStatus(): ?string
    {
        if (isset($this->data['status'])) {
            return $this->data['status'];
        }

        return null;
    }
}