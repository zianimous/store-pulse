<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\ProductBrandsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\ProductBrandsTable Test Case
 */
class ProductBrandsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\ProductBrandsTable
     */
    protected $ProductBrands;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.ProductBrands',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('ProductBrands') ? [] : ['className' => ProductBrandsTable::class];
        $this->ProductBrands = $this->getTableLocator()->get('ProductBrands', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->ProductBrands);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\ProductBrandsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
