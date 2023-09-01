<?php
declare(strict_types=1);

namespace Registry\Test\TestCase\Controller\Component;

use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;
use Registry\Controller\Component\CustomerComponent;

/**
 * Registry\Controller\Component\CustomerComponent Test Case
 */
class CustomerComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \Registry\Controller\Component\CustomerComponent
     */
    public $Customer;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->Customer = new CustomerComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Customer);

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
