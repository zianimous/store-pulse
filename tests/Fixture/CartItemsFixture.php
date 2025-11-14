<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CartItemsFixture
 */
class CartItemsFixture extends TestFixture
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
                'id' => 'a9cf6f96-4439-46d9-b86f-69c17797c003',
                'cart_id' => '7dcf79ea-7a6d-48ea-89a7-93254cb7fc62',
                'product_id' => 1,
                'quantity' => 1,
                'price' => 1.5,
                'created' => '2025-10-20 11:28:04',
            ],
        ];
        parent::init();
    }
}
