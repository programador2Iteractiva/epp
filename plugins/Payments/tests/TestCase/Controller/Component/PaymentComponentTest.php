<?php
declare(strict_types=1);

namespace Payments\Test\TestCase\Controller\Component;

use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;
use Payments\Controller\Component\PaymentComponent;

/**
 * Payments\Controller\Component\PaymentComponent Test Case
 */
class PaymentComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \Payments\Controller\Component\PaymentComponent
     */
    public $Payment;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->Payment = new PaymentComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Payment);

        parent::tearDown();
    }

    /**
     * Test initial setup
     *
     * @return void
     */
    public function testInitialization()
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
