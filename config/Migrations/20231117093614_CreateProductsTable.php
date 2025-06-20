<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateProductsTable extends AbstractMigration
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
            CREATE TABLE products (
                id INT AUTO_INCREMENT PRIMARY KEY,
                name VARCHAR(255) NOT NULL,
                picture VARCHAR(255) NULL,
                description TEXT NULL,
                quantity INT NOT NULL,
                price DECIMAL(10, 2) NOT NULL,
                last_buy_price DECIMAL(10, 2) NULL,
                supplier_id INT NULL,
                category_id INT NULL,
                brand_id INT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                modified_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (supplier_id) REFERENCES suppliers(id),
                FOREIGN KEY (category_id) REFERENCES product_categories(id),
                FOREIGN KEY (brand_id) REFERENCES product_brands(id)
            );
            ALTER TABLE products ENGINE = InnoDB;
        ");
    }
}
