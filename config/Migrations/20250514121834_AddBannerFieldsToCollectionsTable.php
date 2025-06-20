<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddBannerFieldsToCollectionsTable extends AbstractMigration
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
        $table = $this->table('collections');
        
        // Adding street2 column
        $table->addColumn('banner_dir', 'string', ['limit' => 255, 'null' => true])
        ->addColumn('banner_size', 'integer', ['null' => true])
        ->addColumn('banner_type', 'string', ['limit' => 50, 'null' => true]);

        
        $table->update();
    }
}
