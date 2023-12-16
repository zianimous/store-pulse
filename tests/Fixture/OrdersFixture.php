<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * OrdersFixture
 */
class OrdersFixture extends TestFixture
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
                'customer_id' => 1,
                'supplier_id' => 1,
                'order_date' => '2023-11-17',
                'total_quantity' => 1.5,
                'total_ht' => 1.5,
                'total_tva' => 1.5,
                'total_ttc' => 1.5,
                'total_discount' => 1.5,
                'created_at' => 1700217609,
                'modified_at' => 1700217609,
            ],
        ];
        parent::init();
    }
}
