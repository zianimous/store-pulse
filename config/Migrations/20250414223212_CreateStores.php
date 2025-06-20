<?php
declare(strict_types=1);

use Migrations\AbstractMigration;



class CreateStores extends AbstractMigration
{
    public function change()
    {
        $table = $this->table('stores');
        
        $table->addColumn('user_id', 'uuid', [
            'null' => false,
            'comment' => 'Owner of the store',
        ]);

        $table->addColumn('name', 'string', [
            'limit' => 150,
            'null' => false,
            'comment' => 'Store name',
        ]);

        $table->addColumn('slug', 'string', [
            'limit' => 150,
            'null' => false,
            'comment' => 'Used for subdomain routing or URLs',
        ]);

        $table->addColumn('description', 'text', [
            'null' => true,
            'default' => null,
            'comment' => 'Optional store bio or description',
        ]);

        $table->addColumn('logo_url', 'string', [
            'limit' => 255,
            'null' => true,
            'default' => null,
            'comment' => 'Store logo image path or URL',
        ]);

        $table->addColumn('cover_image_url', 'string', [
            'limit' => 255,
            'null' => true,
            'default' => null,
            'comment' => 'Optional header/cover image',
        ]);

        $table->addColumn('primary_color', 'string', [
            'limit' => 20,
            'null' => true,
            'default' => null,
            'comment' => 'Used for theming',
        ]);

        $table->addColumn('currency', 'string', [
            'limit' => 10,
            'null' => true,
            'default' => 'USD',
            'comment' => 'Currency used in this store',
        ]);

        $table->addColumn('custom_domain', 'string', [
            'limit' => 255,
            'null' => true,
            'default' => null,
            'comment' => 'Custom domain if connected (e.g. mystore.com)',
        ]);

        $table->addColumn('timezone', 'string', [
            'limit' => 100,
            'null' => true,
            'default' => 'UTC',
            'comment' => 'Store timezone for invoices, stats, etc.',
        ]);

        $table->addColumn('is_active', 'boolean', [
            'default' => true,
            'comment' => 'Store status',
        ]);

        $table->addColumn('created', 'datetime', ['default' => 'CURRENT_TIMESTAMP'])
              ->addColumn('modified', 'datetime', ['default' => 'CURRENT_TIMESTAMP']);

        $table->addIndex(['user_id']);
        $table->addIndex(['slug'], ['unique' => true]);
        $table->addIndex(['custom_domain'], ['unique' => true]);
        
        $table->create();
    }
}

