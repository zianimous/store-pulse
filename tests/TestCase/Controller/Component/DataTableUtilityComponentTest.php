<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\DataTableUtilityComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\DataTableUtilityComponent Test Case
 */
class DataTableUtilityComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Controller\Component\DataTableUtilityComponent
     */
    protected $DataTableUtility;

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->DataTableUtility = new DataTableUtilityComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DataTableUtility);

        parent::tearDown();
    }
}
