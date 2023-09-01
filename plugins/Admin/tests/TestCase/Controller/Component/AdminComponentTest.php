<?php
declare(strict_types=1);

namespace Admin\Test\TestCase\Controller\Component;

use Admin\Controller\Component\AdminComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * Admin\Controller\Component\AdminComponent Test Case
 */
class AdminComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \Admin\Controller\Component\AdminComponent
     */
    public $Admin;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->Admin = new AdminComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Admin);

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
