<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateCartsHandlingTable extends AbstractMigration
{
    public function change(): void
    {
        // ------------------------
        // Carts
        // ------------------------
        $this->table('carts', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'uuid', ['null' => false]) // ✅ must be NOT NULL
            ->addColumn('user_id', 'uuid', ['null' => true])
            ->addColumn('store_id', 'uuid', ['null' => false])
            ->addColumn('session_id', 'string', ['limit' => 255, 'null' => true])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addColumn('updated', 'datetime', [
                'default' => 'CURRENT_TIMESTAMP',
                'update' => 'CURRENT_TIMESTAMP'
            ])
            ->create();

        // ------------------------
        // Cart Items
        // ------------------------
        $this->table('cart_items', ['id' => false, 'primary_key' => ['id']])
            ->addColumn('id', 'uuid', ['null' => false]) // ✅ must be NOT NULL
            ->addColumn('cart_id', 'uuid', ['null' => false])
            ->addColumn('product_id', 'integer', ['null' => false])
            ->addColumn('quantity', 'integer', ['default' => 1])
            ->addColumn('price', 'decimal', ['precision' => 10, 'scale' => 2, 'null' => false])
            ->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
            ->addForeignKey('cart_id', 'carts', 'id', ['delete'=> 'CASCADE'])
            ->create();
    }
}
