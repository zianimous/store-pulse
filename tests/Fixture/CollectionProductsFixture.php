<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CollectionProductsFixture
 */
class CollectionProductsFixture extends TestFixture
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
                'collection_id' => '843353b1-dc21-4714-af5c-4915e6dee095',
                'product_id' => 1,
                'created' => '2025-05-14 22:13:50',
                'modified' => '2025-05-14 22:13:50',
            ],
        ];
        parent::init();
    }
}
