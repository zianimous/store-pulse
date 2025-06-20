<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\StoreSettingsComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\StoreSettingsComponent Test Case
 */
class StoreSettingsComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Controller\Component\StoreSettingsComponent
     */
    protected $StoreSettings;

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->StoreSettings = new StoreSettingsComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->StoreSettings);

        parent::tearDown();
    }
}
