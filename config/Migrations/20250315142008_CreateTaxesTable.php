<?php
use Migrations\AbstractMigration;

class CreateTaxesTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('taxes');
        $table->addColumn('name', 'string', [
            'limit' => 255,
            'null' => false
        ]);
        $table->addColumn('rate', 'decimal', [
            'precision' => 5,
            'scale' => 2,
            'null' => false
        ]);
        $table->addColumn('created_at', 'timestamp', [
            'default' => 'CURRENT_TIMESTAMP',
            'null' => false
        ]);
        $table->addColumn('modified_at', 'timestamp', [
            'default' => 'CURRENT_TIMESTAMP',
            'update' => 'CURRENT_TIMESTAMP',
            'null' => false
        ]);
        $table->create();
    }
}
