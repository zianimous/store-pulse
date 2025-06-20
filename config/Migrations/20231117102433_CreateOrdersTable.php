<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateOrdersTable extends AbstractMigration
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
            CREATE TABLE orders (
                id INT AUTO_INCREMENT PRIMARY KEY,
                customer_id INT NULL,
                supplier_id INT NULL,
                order_date DATE NOT NULL,
                total_quantity DECIMAL(10, 2) NOT NULL,
                total_ht DECIMAL(10, 2) NOT NULL,
                total_tva DECIMAL(10, 2) NOT NULL,
                total_ttc DECIMAL(10, 2) NOT NULL,
                total_discount DECIMAL(10, 2) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                modified_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (customer_id) REFERENCES customers(id),
                FOREIGN KEY (supplier_id) REFERENCES suppliers(id)
            );
            ALTER TABLE orders ENGINE = InnoDB;
        ");
    }
}
