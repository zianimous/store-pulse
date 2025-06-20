<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AlterCollectionProductsPrimaryKey extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('collection_products');

        // Set composite primary key
        $table->addPrimaryKey(['collection_id', 'product_id']);

        $table->update();
    }
}
