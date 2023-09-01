<?php
declare(strict_types=1);

namespace Registry\Test\TestCase\Controller\Component;

use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;
use Registry\Controller\Component\DomainComponent;

/**
 * Registry\Controller\Component\DomainComponent Test Case
 */
class DomainComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \Registry\Controller\Component\DomainComponent
     */
    public $Domain;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->Domain = new DomainComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Domain);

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
