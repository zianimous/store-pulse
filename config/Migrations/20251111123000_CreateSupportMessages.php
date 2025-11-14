<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateSupportMessages extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('support_messages');
        $table
            ->addColumn('store_id', 'integer', ['null' => false])
            ->addColumn('name', 'string', ['limit' => 150, 'null' => true])
            ->addColumn('email', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('subject', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('message', 'text', ['null' => false])
            ->addColumn('status', 'string', ['limit' => 50, 'default' => 'new', 'null' => false])
            ->addColumn('is_read', 'boolean', ['default' => 0, 'null' => false])
            ->addTimestamps()
            ->addIndex(['store_id'])
            ->create();
    }
}

