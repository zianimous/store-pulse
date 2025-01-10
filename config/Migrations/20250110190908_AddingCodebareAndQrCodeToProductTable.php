<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddingCodebareAndQrCodeToProductTable extends AbstractMigration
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
        $this->execute('
        ALTER TABLE `products` 
            ADD `ean_13` VARCHAR(13) NULL AFTER `name`, 
            ADD `qr_code` VARCHAR(255) NULL AFTER `ean_13`; 
        ');
    }
}
