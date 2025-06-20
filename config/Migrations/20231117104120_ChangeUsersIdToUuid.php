<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

class ChangeUsersIdToUuid extends AbstractMigration
{
    public function change(): void
    {
        // Change the 'id' column in the 'users' table to UUID type
        $this->table('users')
            ->changeColumn('id', 'uuid', ['null' => false])
            ->update();
    }
}
