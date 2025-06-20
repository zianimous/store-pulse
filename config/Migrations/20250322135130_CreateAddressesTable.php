<?php
declare(strict_types=1);

use Phinx\Migration\AbstractMigration;

class CreateAddressesTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('addresses');
        $table
            ->addColumn('customer_id', 'integer', ['null' => true])
            ->addColumn('supplier_id', 'integer', ['null' => true])
            ->addColumn('street', 'string', ['limit' => 255])
            ->addColumn('city', 'string', ['limit' => 100])
            ->addColumn('state', 'string', ['limit' => 100, 'null' => true])
            ->addColumn('postal_code', 'string', ['limit' => 20, 'null' => true])
            ->addColumn('country', 'string', ['limit' => 100])
            ->addTimestamps('created_at', 'modified_at')
            ->create();
    }
}




