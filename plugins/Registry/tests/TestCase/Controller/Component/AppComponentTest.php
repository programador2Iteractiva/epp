<?php
declare(strict_types=1);

namespace Registry\Test\TestCase\Controller\Component;

use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;
use Registry\Controller\Component\AppComponent;

/**
 * Registry\Controller\Component\AppComponent Test Case
 */
class AppComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \Registry\Controller\Component\AppComponent
     */
    public $App;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->App = new AppComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->App);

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
