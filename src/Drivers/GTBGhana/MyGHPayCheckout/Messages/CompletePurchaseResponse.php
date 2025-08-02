<?php

namespace SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages;

use Omnipay\Common\Message\AbstractResponse;
use Omnipay\Common\Message\ResponseInterface;
use SerenityTechnologies\GhanaPayments\enums\TransactionStatus;

class CompletePurchaseResponse extends AbstractResponse implements ResponseInterface
{

    protected mixed $statusCode;

    public function __construct(CompletePurchaseRequest $request, $data, $statusCode = 200)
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
        if (isset($this->data['status'])) {
            $status = TransactionStatus::tryFrom($this->data['status']);
            return $status === TransactionStatus::COMPLETED;
        }

        return false;
    }

    /**
     * Is the transaction pending?
     *
     * @return boolean
     */
    public function isPending(): bool
    {
        if (isset($this->data['status'])) {
            $status = TransactionStatus::tryFrom($this->data['status']);
            return $status === TransactionStatus::PENDING;
        }

        return false;
    }

    /**
     * Has the transaction expired?
     *
     * @return boolean
     */
    public function isExpired(): bool
    {
        if (isset($this->data['status'])) {
            $status = TransactionStatus::tryFrom($this->data['status']);
            return $status === TransactionStatus::EXPIRED;
        }

        return false;
    }

    /**
     * Has the transaction failed?
     *
     * @return boolean
     */
    public function isCancelled(): bool
    {
        if (isset($this->data['status'])) {
            $status = TransactionStatus::tryFrom($this->data['status']);
            return $status === TransactionStatus::FAILED || $status === TransactionStatus::EXPIRED;
        }

        return false;
    }

    /**
     * Get the transaction reference
     *
     * @return string|null
     */
    public function getTransactionReference(): ?string
    {
        // Session code is used as transaction reference
        return $this->request->getSessionCode();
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