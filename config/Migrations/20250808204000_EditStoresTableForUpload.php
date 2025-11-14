<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class EditStoresTableForUpload extends AbstractMigration
{
    public function change(): void
    {
        $table = $this->table('stores');

        // Rename existing columns
        if ($table->hasColumn('logo_url')) {
            $table->renameColumn('logo_url', 'logo');
        }
        if ($table->hasColumn('cover_image_url')) {
            $table->renameColumn('cover_image_url', 'cover');
        }

        // Add Upload Behavior fields for logo
        if (!$table->hasColumn('logo_dir')) {
            $table->addColumn('logo_dir', 'string', [
                'limit' => 255,
                'null' => true,
                'default' => null,
            ]);
        }
        if (!$table->hasColumn('logo_size')) {
            $table->addColumn('logo_size', 'integer', [
                'null' => true,
                'default' => null,
            ]);
        }
        if (!$table->hasColumn('logo_type')) {
            $table->addColumn('logo_type', 'string', [
                'limit' => 100,
                'null' => true,
                'default' => null,
            ]);
        }

        // Add Upload Behavior fields for cover
        if (!$table->hasColumn('cover_dir')) {
            $table->addColumn('cover_dir', 'string', [
                'limit' => 255,
                'null' => true,
                'default' => null,
            ]);
        }
        if (!$table->hasColumn('cover_size')) {
            $table->addColumn('cover_size', 'integer', [
                'null' => true,
                'default' => null,
            ]);
        }
        if (!$table->hasColumn('cover_type')) {
            $table->addColumn('cover_type', 'string', [
                'limit' => 100,
                'null' => true,
                'default' => null,
            ]);
        }

        $table->update();
    }
}
