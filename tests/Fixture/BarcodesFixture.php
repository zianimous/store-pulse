<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * BarcodesFixture
 */
class BarcodesFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'id' => 1,
                'product_id' => 1,
                'barcode_value' => 'Lorem ipsum dolor sit amet',
                'is_primary' => 1,
                'created' => '2025-06-08 10:22:44',
                'modified' => '2025-06-08 10:22:44',
            ],
        ];
        parent::init();
    }
}
