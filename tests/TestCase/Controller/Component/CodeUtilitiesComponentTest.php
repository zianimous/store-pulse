<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\CodeUtilitiesComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\CodeUtilitiesComponent Test Case
 */
class CodeUtilitiesComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Controller\Component\CodeUtilitiesComponent
     */
    protected $CodeUtilities;

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->CodeUtilities = new CodeUtilitiesComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->CodeUtilities);

        parent::tearDown();
    }
}
