<?php

namespace SerenityTechnologies\GhanaPayments\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Omnipay\Common\Message\ResponseInterface purchase(array $options = [])
 * @method static \Omnipay\Common\Message\ResponseInterface completePurchase(array $options = [])
 * @method static \Omnipay\Common\Message\NotificationInterface acceptNotification(array $options = [])
 * @method static string getName()
 * @method static array getDefaultParameters()
 * @method static mixed getParameter(string $key)
 * @method static \Omnipay\Common\AbstractGateway setParameter(string $key, mixed $value)
 * @method static \Omnipay\Common\AbstractGateway setTestMode(bool $testMode)
 * @method static bool getTestMode()
 *
 * @see \SerenityTechnologies\GhanaPayments\Drivers\AbstractDriver
 */
class GhanaPayments extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'ghana-payments';
    }
}