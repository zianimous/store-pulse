<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddCreatedByAndEditedByToOrdersProducts extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('products_orders');
        $table->addColumn('created_by', 'integer', ['null' => true, 'default' => null, 'after' => 'modified_at'])
              ->addColumn('edited_by', 'integer', ['null' => true, 'default' => null, 'after' => 'created_by'])
              ->addForeignKey('created_by', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
              ->addForeignKey('edited_by', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
              ->update();
    }
}
