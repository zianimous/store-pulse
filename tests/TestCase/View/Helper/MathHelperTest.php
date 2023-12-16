<?php
declare(strict_types=1);

namespace App\Test\TestCase\View\Helper;

use App\View\Helper\MathHelper;
use Cake\TestSuite\TestCase;
use Cake\View\View;

/**
 * App\View\Helper\MathHelper Test Case
 */
class MathHelperTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\View\Helper\MathHelper
     */
    protected $Math;

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $view = new View();
        $this->Math = new MathHelper($view);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->Math);

        parent::tearDown();
    }
}
