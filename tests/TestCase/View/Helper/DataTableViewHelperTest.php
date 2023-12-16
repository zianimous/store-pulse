<?php
declare(strict_types=1);

namespace App\Test\TestCase\View\Helper;

use App\View\Helper\DataTableViewHelper;
use Cake\TestSuite\TestCase;
use Cake\View\View;

/**
 * App\View\Helper\DataTableViewHelper Test Case
 */
class DataTableViewHelperTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\View\Helper\DataTableViewHelper
     */
    protected $DataTableView;

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $view = new View();
        $this->DataTableView = new DataTableViewHelper($view);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->DataTableView);

        parent::tearDown();
    }
}
