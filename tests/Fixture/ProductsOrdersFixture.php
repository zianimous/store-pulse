<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductsOrdersFixture
 */
class ProductsOrdersFixture extends TestFixture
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
                'order_id' => 1,
                'product_id' => 1,
                'quantity' => 1,
                'pmp' => 1,
                'ht' => 1,
                'tva' => 1,
                'ttc' => 1,
                'created_at' => 1700217466,
                'modified_at' => 1700217466,
            ],
        ];
        parent::init();
    }
}
