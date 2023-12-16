<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateProductModelTable extends AbstractMigration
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
        $this->execute("
            CREATE TABLE `product_models` (
                `id` INT NOT NULL AUTO_INCREMENT , `model_name` VARCHAR(150) NOT NULL , 
                `brand_id` INT NULL , 
                `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , 
                `modified_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP , 
                PRIMARY KEY (`id`)
            ) ENGINE = InnoDB;
        ");
        $this->execute("
            ALTER TABLE `products` ADD `model_id` INT NULL AFTER `brand_id`;
        ");
    }
}
