<?php
declare(strict_types=1);

namespace Whm\Test\TestCase\Controller\Component;

use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;
use Whm\Controller\Component\AccountComponent;

/**
 * Whm\Controller\Component\AccountComponent Test Case
 */
class AccountComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \Whm\Controller\Component\AccountComponent
     */
    public $Account;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->Account = new AccountComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Account);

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
