<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddTaxIdToOrdersTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('orders');
        $this->execute('ALTER TABLE `taxes` CHANGE `id` `id` INT NOT NULL AUTO_INCREMENT; ');
        $table->addColumn('tax_id', 'integer', ['null' => true, 'default' => null])
              ->addForeignKey('tax_id', 'taxes', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
              ->update();
    }
}