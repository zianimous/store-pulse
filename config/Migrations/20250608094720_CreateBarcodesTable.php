<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateBarcodesTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('barcodes');
        
        $table->addColumn('product_id', 'integer', [
            'null' => false,
            'comment' => 'Foreign key to products table'
        ]);
        
        $table->addColumn('barcode_value', 'string', [
            'limit' => 255,
            'null' => false,
            'comment' => 'The actual barcode value (EAN, UPC, etc.)'
        ]);
        
        $table->addColumn('is_primary', 'boolean', [
            'default' => false,
            'null' => false,
            'comment' => 'Whether this is the primary barcode for the product'
        ]);
        
        $table->addColumn('created', 'datetime', [
            'default' => 'CURRENT_TIMESTAMP',
            'null' => false
        ]);
        
        $table->addColumn('modified', 'datetime', [
            'default' => 'CURRENT_TIMESTAMP',
            'null' => false,
            'update' => 'CURRENT_TIMESTAMP'
        ]);
        
        // Indexes
        $table->addIndex(['product_id']);
        $table->addIndex(['barcode_value'], ['unique' => true]);
        
        // Foreign key constraint (uncomment if you want to enforce referential integrity)
        // $table->addForeignKey('product_id', 'products', 'id', [
        //     'delete' => 'CASCADE',
        //     'update' => 'CASCADE'
        // ]);
        
        $table->create();
    }
}