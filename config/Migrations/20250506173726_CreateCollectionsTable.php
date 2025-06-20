<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateCollectionsTable extends AbstractMigration
{
    /**
     * Change Method.
     *
     * More information on this method is available here:
     * https://book.cakephp.org/phinx/0/en/migrations.html#the-change-method
     * @return void
     */
    public function change(): void
    {
        $table = $this->table('collections', ['id' => false, 'primary_key' => ['id']]);

        $table
            ->addColumn('id', 'uuid', ['null' => false])
            ->addColumn('store_id', 'uuid', ['null' => false])
            ->addColumn('title', 'string', ['limit' => 255, 'null' => false])
            ->addColumn('banner', 'string', ['limit' => 255, 'null' => true]) // image path
            ->addColumn('description', 'text', ['null' => true])
            ->addColumn('banner_has_full_info', 'boolean', ['default' => true])
            ->addColumn('is_active', 'boolean', ['default' => true])
            ->addColumn('created', 'datetime')
            ->addColumn('modified', 'datetime')
            ->addForeignKey('store_id', 'stores', 'id', ['delete' => 'CASCADE'])
            ->create();
    }
}
