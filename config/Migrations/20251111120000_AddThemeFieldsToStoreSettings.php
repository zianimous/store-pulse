<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class AddThemeFieldsToStoreSettings extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('store_settings', ['id' => false, 'primary_key' => ['store_id']]);
        if (!$table->hasColumn('theme')) {
            $table->addColumn('theme', 'string', ['null' => true, 'limit' => 100, 'default' => null]);
        }
        if (!$table->hasColumn('theme_primary_color')) {
            $table->addColumn('theme_primary_color', 'string', ['null' => true, 'limit' => 20, 'default' => null]);
        }
        if (!$table->hasColumn('theme_secondary_color')) {
            $table->addColumn('theme_secondary_color', 'string', ['null' => true, 'limit' => 20, 'default' => null]);
        }
        if (!$table->hasColumn('theme_background_color')) {
            $table->addColumn('theme_background_color', 'string', ['null' => true, 'limit' => 20, 'default' => null]);
        }
        if (!$table->hasColumn('theme_text_color')) {
            $table->addColumn('theme_text_color', 'string', ['null' => true, 'limit' => 20, 'default' => null]);
        }
        if (!$table->hasColumn('theme_button_color')) {
            $table->addColumn('theme_button_color', 'string', ['null' => true, 'limit' => 20, 'default' => null]);
        }
        $table->update();
    }
}

