<?php

namespace SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout;

use SerenityTechnologies\GhanaPayments\Drivers\AbstractDriver;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\CompletePurchaseRequest;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\MyGHPayNotification;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\Messages\PurchaseRequest;

/**
// * @method \Omnipay\Common\Message\NotificationInterface acceptNotification(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface authorize(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface completeAuthorize(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface capture(array $options = array())
// * @method \Omnipay\Common\Message\RequestInterface purchase(array $options = array())
// * @method \Omnipay\Common\Message\RequestInterface completePurchase(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface refund(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface fetchTransaction(array $options = [])
 * @method \Omnipay\Common\Message\RequestInterface void(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface createCard(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface updateCard(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface deleteCard(array $options = array())
 */
class MyGHPayCheckout extends AbstractDriver
{
    /**
     * @inheritDoc
     */
    public function getName(): string
    {
        return 'MyGHPayCheckout';
    }

    /**
     * Get the gateway parameters
     *
     * @return array
     */
    public function getDefaultParameters(): array
    {
        return [
            'username' => '',
            'password' => '',
            'testMode' => false,
        ];
    }

    /**
     * Set driver configuration
     *
     * @param array $config
     * @return void
     */
    public function setConfig(array $config): void
    {
        parent::setConfig($config);

        // Set MyGHPay specific parameters
        if (isset($config['merchant_id'])) {
            $this->setUsername($config['merchant_id']);
        }

        if (isset($config['merchant_key'])) {
            $this->setPassword($config['merchant_key']);
        }
    }
    /**
     * Get the username
     *
     * @return string
     */
    public function getUsername(): string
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
     * @return string
     */
    public function getPassword(): string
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
     * Get all parameters as an array, excluding sensitive data
     *
     * @return array
     */
    public function getParameters(): array
    {
        $parameters = parent::getParameters();

        // Remove sensitive data
        unset($parameters['password']);

        return $parameters;
    }
    /**
     * Purchase a payment
     *
     * @param array $options
     * @return \Omnipay\Common\Message\RequestInterface
     */
    public function purchase(array $options = array()): \Omnipay\Common\Message\RequestInterface
    {
        return $this->createRequest(PurchaseRequest::class, $options);
    }

    /**
     * Complete purchase
     *
     * @param array $options
     * @return \Omnipay\Common\Message\RequestInterface
     */
    public function completePurchase(array $options = array()): \Omnipay\Common\Message\RequestInterface
    {
        return $this->createRequest(CompletePurchaseRequest::class, $options);
    }

    /**
     * Accept notification
     *
     * @param array $options
     * @return \Omnipay\Common\Message\NotificationInterface
     */
    public function acceptNotification(array $options = array()): \Omnipay\Common\Message\NotificationInterface
    {
        return new MyGHPayNotification();
    }

    public function __call(string $name, array $arguments)
    {
        // Handle any methods not explicitly implemented
        $method = $arguments[0] ?? [];
        $className = 'SerenityTechnologies\\GhanaPayments\\Drivers\\GTBGhana\\Messages\\' . ucfirst($name) . 'Request';
        if (class_exists($className)) {
            return $this->createRequest($className, $method);
        }

        throw new \BadMethodCallException("Method [$name] is not supported by this gateway.");
    }
}