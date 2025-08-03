<?php

namespace SerenityTechnologies\GhanaPayments\Drivers;

use Omnipay\Common\AbstractGateway;
use SerenityTechnologies\GhanaPayments\Drivers\DriverInterface;

/**
 * @method \Omnipay\Common\Message\NotificationInterface acceptNotification(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface authorize(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface completeAuthorize(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface capture(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface purchase(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface completePurchase(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface refund(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface fetchTransaction(array $options = [])
 * @method \Omnipay\Common\Message\RequestInterface void(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface createCard(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface updateCard(array $options = array())
 * @method \Omnipay\Common\Message\RequestInterface deleteCard(array $options = array())
 */
abstract class AbstractDriver extends AbstractGateway implements DriverInterface
{

    protected array $config = [];

    /**
     * Set driver configuration
     *
     * @param array $config
     * @return void
     */
    public function setConfig(array $config): void
    {
        $this->config = $config;

        // Set common parameters
        if (isset($config['test_mode'])) {
            $this->setTestMode($config['test_mode']);
        }
    }

    /**
     * Get driver configuration
     *
     * @return array
     */
    public function getConfig(): array
    {
        return $this->config;
    }
}