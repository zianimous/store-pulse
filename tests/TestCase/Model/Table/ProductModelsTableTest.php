<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProductModelsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ProductModelsTable Test Case
 */
class ProductModelsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ProductModelsTable
     */
    protected $ProductModels;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.ProductModels',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ProductModels') ? [] : ['className' => ProductModelsTable::class];
        $this->ProductModels = $this->getTableLocator()->get('ProductModels', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ProductModels);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\ProductModelsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
