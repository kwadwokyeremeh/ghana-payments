<?php

namespace SerenityTechnologies\GhanaPayments\Tests\Drivers\GTBGhana\MyGHPayCheckout;

use PHPUnit\Framework\TestCase;
use SerenityTechnologies\GhanaPayments\Drivers\GTBGhana\MyGHPayCheckout\MyGHPayCheckout;

class MyGHPayCheckoutTest extends TestCase
{
    public function testGetNameReturnsCorrectName()
    {
        $gateway = new MyGHPayCheckout();

        $this->assertEquals('MyGHPayCheckout', $gateway->getName());
    }

    public function testGetDefaultParameters()
    {
        $gateway = new MyGHPayCheckout();
        $defaults = $gateway->getDefaultParameters();

        $this->assertArrayHasKey('username', $defaults);
        $this->assertArrayHasKey('password', $defaults);
        $this->assertArrayHasKey('testMode', $defaults);

        $this->assertEquals('', $defaults['username']);
        $this->assertEquals('', $defaults['password']);
        $this->assertFalse($defaults['testMode']);
    }

    public function testUsernameAndPasswordSettersAndGetters()
    {
        $gateway = new MyGHPayCheckout();

        $gateway->setUsername('testuser');
        $gateway->setPassword('testpass');

        $this->assertEquals('testuser', $gateway->getUsername());
        $this->assertEquals('testpass', $gateway->getPassword());
    }
}