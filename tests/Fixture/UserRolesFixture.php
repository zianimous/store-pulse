<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * UserRolesFixture
 */
class UserRolesFixture extends TestFixture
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
                'role_name' => 'Lorem ipsum dolor sit amet',
                'created_at' => 1700217415,
                'modified_at' => 1700217415,
            ],
        ];
        parent::init();
    }
}
