<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * CartsFixture
 */
class CartsFixture extends TestFixture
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
                'id' => 'cb17109e-102e-44b9-8289-92bfb6c5c61e',
                'user_id' => 'c8fcc30c-7cc6-4267-a934-e0c513c71eb5',
                'store_id' => '391b52ac-f507-4644-a49c-bb7dc9c7bb92',
                'session_id' => 'Lorem ipsum dolor sit amet',
                'created' => '2025-10-20 11:27:41',
                'updated' => '2025-10-20 11:27:41',
            ],
        ];
        parent::init();
    }
}
