<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * ProductModelsFixture
 */
class ProductModelsFixture extends TestFixture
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
                'model_name' => 'Lorem ipsum dolor sit amet',
                'brand_id' => 1,
                'created_at' => '2023-11-23 19:04:29',
                'modified_at' => '2023-11-23 19:04:29',
            ],
        ];
        parent::init();
    }
}
