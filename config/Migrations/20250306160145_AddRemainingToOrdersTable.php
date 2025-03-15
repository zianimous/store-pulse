<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddRemainingToOrdersTable extends AbstractMigration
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
        $table = $this->table('orders');
        $table->addColumn('remaining', 'decimal', [
            'precision' => 10,
            'scale' => 2,
            'default' => 0.00,
            'after' => 'total_ttc'
        ])
              ->update();
    }
}
