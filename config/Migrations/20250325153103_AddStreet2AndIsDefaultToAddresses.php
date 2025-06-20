<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddStreet2AndIsDefaultToAddresses extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('addresses');
        
        // Adding street2 column
        $table->addColumn('street2', 'string', [
            'default' => null,
            'null' => true,
            'limit' => 255,
        ])
        ->addColumn('is_default', 'boolean', [
            'default' => false,
            'null' => false,
        ])
        ->addColumn('latitude', 'decimal', [
        'precision' => 10,
        'scale' => 8,
        'null' => true,
        ])
        ->addColumn('longitude', 'decimal', [
            'precision' => 11,
            'scale' => 8,
            'null' => true,
        ]);

        
        $table->update();
    }
}
