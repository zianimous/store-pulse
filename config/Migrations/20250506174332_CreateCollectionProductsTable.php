<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateCollectionProductsTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('collection_products', ['id' => false]);

        $table
            ->addColumn('collection_id', 'uuid', ['null' => false])
            ->addColumn('product_id', 'integer', ['null' => false]) // fixed type: was "int", now "integer"
            ->addColumn('created', 'datetime')
            ->addColumn('modified', 'datetime')
            ->addIndex(['collection_id', 'product_id'], ['unique' => true])
            ->addForeignKey('collection_id', 'collections', 'id', ['delete' => 'CASCADE'])
            ->addForeignKey('product_id', 'products', 'id', ['delete' => 'CASCADE'])
            ->create();
    }
}
