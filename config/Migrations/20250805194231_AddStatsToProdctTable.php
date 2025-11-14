<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddStatsToProdctTable extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('products');
        
        $table->addColumn('out_of_stock', 'boolean', [
            'default' => false,
            'null' => false,
            'comment' => 'to consider if the product is available for saling'
        ]);

        
        
        $table->update();
    }
}