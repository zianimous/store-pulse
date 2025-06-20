<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\StoreSettingsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\StoreSettingsTable Test Case
 */
class StoreSettingsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\StoreSettingsTable
     */
    protected $StoreSettings;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.StoreSettings',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('StoreSettings') ? [] : ['className' => StoreSettingsTable::class];
        $this->StoreSettings = $this->getTableLocator()->get('StoreSettings', $config);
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

    /**
     * Test validationDefault method
     *
     * @return void
     * @uses \App\Model\Table\StoreSettingsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
