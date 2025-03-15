<?php
use Migrations\AbstractMigration;

class AddPhotoFieldsToProductsTable extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('products');
        $table->addColumn('picture_dir', 'string', [
            'limit' => 255,
            'null' => true,
            'default' => null,
            'after' => 'picture',
        ])
        ->addColumn('picture_size', 'integer', [
            'null' => true,
            'default' => null,
            'after' => 'picture_dir',
        ])
        ->addColumn('picture_type', 'string', [
            'limit' => 255,
            'null' => true,
            'default' => null,
            'after' => 'picture_size',
        ])
        ->update();
    }
}
