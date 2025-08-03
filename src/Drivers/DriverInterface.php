<?php

namespace SerenityTechnologies\GhanaPayments\Drivers;

interface DriverInterface
{
    /**
     * Get the driver name
     *
     * @return string
     */
    // public function getName(): string;

    /**
     * Set driver configuration
     *
     * @param array $config
     * @return void
     */
    public function setConfig(array $config): void;

    /**
     * Create a purchase request
     *
     * @param array $options
     * @return \Omnipay\Common\Message\RequestInterface
     */
    public function purchase(array $options = []): \Omnipay\Common\Message\RequestInterface;

    /**
     * Complete a purchase request
     *
     * @param array $options
     * @return \Omnipay\Common\Message\RequestInterface
     */
    public function completePurchase(array $options = []): \Omnipay\Common\Message\RequestInterface;

    /**
     * Accept notification
     *
     * @param array $options
     * @return \Omnipay\Common\Message\NotificationInterface
     */
    public function acceptNotification(array $options = []): \Omnipay\Common\Message\NotificationInterface;
}