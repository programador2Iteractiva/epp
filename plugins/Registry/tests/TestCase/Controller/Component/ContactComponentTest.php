<?php
declare(strict_types=1);

namespace Registry\Test\TestCase\Controller\Component;

use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;
use Registry\Controller\Component\ContactComponent;

/**
 * Registry\Controller\Component\ContactComponent Test Case
 */
class ContactComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \Registry\Controller\Component\ContactComponent
     */
    public $Contact;

    /**
     * setUp method
     *
     * @return void
     */
    public function setUp()
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->Contact = new ContactComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    public function tearDown()
    {
        unset($this->Contact);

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
