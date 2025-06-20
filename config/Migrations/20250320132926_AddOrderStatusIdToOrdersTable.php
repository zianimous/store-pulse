<?php
use Migrations\AbstractMigration;

class AddOrderStatusIdToOrdersTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('orders');
        $table->addColumn('order_status_id', 'integer', [
            'null' => false,
            'default' => 1, 
            'signed' => false
        ])
        ->addForeignKey('order_status_id', 'order_statuses', 'id', [
            'delete' => 'RESTRICT',
            'update' => 'CASCADE'
        ])
        ->update();
    }
}
