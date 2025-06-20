<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddStoreIdToMultipleTables extends AbstractMigration
{
    public function change(): void
    {
        $tables = [
            'products',
            'orders',
            'products_orders',
            'product_brands',
            'product_categories',
            'product_models',
            'customers',
            'suppliers',
            'addresses',
            'contacts',
            'taxes',
        ];

        foreach ($tables as $tableName) {
            $table = $this->table($tableName);
            if (!$table->hasColumn('store_id')) {
                $table->addColumn('store_id', 'uuid', [
                    'null' => false,
                    'after' => 'id', // Add after ID for consistency
                    'comment' => 'Foreign key to stores table'
                ]);
                $table->addIndex(['store_id']);
                $table->update();
            }
        }
    }
}
