<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

class AddCreatedByAndEditedByToTables extends AbstractMigration
{
    public function change(): void
    {
        // List of tables to add created_by and edited_by columns
        
        $tables = [
            'addresses',
            'contacts',
            'customers',
            'orders',
            'order_statuses',
            'products',
            'products_orders',
            'product_brands',
            'product_categories',
            'product_models',
            'suppliers',
            'taxes',
        ];

        // Loop through each table and add created_by and edited_by columns
        foreach ($tables as $table) {
            $this->table($table)
                ->addColumn('created_by', 'uuid', ['null' => true, 'after' => 'modified_at']) // Adjust position as necessary
                ->addColumn('edited_by', 'uuid', ['null' => true, 'after' => 'created_by'])
                ->update();
        }

        $this->execute("ALTER TABLE addresses MODIFY created_by CHAR(36) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin;");
        $this->execute("ALTER TABLE addresses MODIFY edited_by CHAR(36) CHARACTER SET utf8mb3 COLLATE utf8mb3_bin;");
        

        // Optionally, you can add foreign key constraints to link these columns to the `users` table
        foreach ($tables as $table) {
            $this->table($table)
                ->addForeignKey('created_by', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
                ->addForeignKey('edited_by', 'users', 'id', ['delete' => 'SET_NULL', 'update' => 'CASCADE'])
                ->update();
        }
    }
}
