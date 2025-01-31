<?php
declare(strict_types=1);

namespace App\Test\TestCase\Controller\Component;

use App\Controller\Component\StatsComponent;
use Cake\Controller\ComponentRegistry;
use Cake\TestSuite\TestCase;

/**
 * App\Controller\Component\StatsComponent Test Case
 */
class StatsComponentTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Controller\Component\StatsComponent
     */
    protected $Stats;

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $registry = new ComponentRegistry();
        $this->Stats = new StatsComponent($registry);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Stats);

        parent::tearDown();
    }
}
