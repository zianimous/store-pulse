<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddConstraintsToAddressesTable extends AbstractMigration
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
        $this->execute(
            'ALTER TABLE `addresses` 
            ADD CONSTRAINT `customer_id_address` 
            FOREIGN KEY (`customer_id`) 
            REFERENCES `customers`(`id`) 
            ON DELETE SET NULL ON UPDATE RESTRICT;'
        );
        $this->execute(
            'ALTER TABLE `addresses` 
            ADD CONSTRAINT `supplier_id_address` 
            FOREIGN KEY (`supplier_id`) 
            REFERENCES `suppliers`(`id`) 
            ON DELETE SET NULL ON UPDATE RESTRICT;'
        );
    }
}
