<?php
declare(strict_types=1);

use Migrations\AbstractMigration;

class CreateStoreSettings extends AbstractMigration
{
    public function change(): void
    {
      $table = $this->table('store_settings', ['id' => false, 'primary_key' => ['store_id']]);

      $table->addColumn('store_id', 'uuid', ['null' => false]) // <-- Add 'null' => false here
            ->addForeignKey('store_id', 'stores', 'id', [
                  'delete'=> 'CASCADE',
                  'update'=> 'NO_ACTION'
              ]);

        // --- General Settings ---
        $table->addColumn('default_timezone', 'string', ['default' => 'UTC'])
              ->addColumn('currency', 'string', ['default' => 'USD', 'limit' => 10])
              ->addColumn('contact_email', 'string', ['null' => true])
              ->addColumn('slogan', 'string', ['null' => true])
              ->addColumn('name_in_header', 'string', ['null' => true]);

        // --- Company Info ---
        $table->addColumn('company_name', 'string', ['null' => true])
              ->addColumn('company_logo', 'string', ['null' => true])
              ->addColumn('company_address', 'string', ['null' => true])
              ->addColumn('company_phone', 'string', ['null' => true]);

        // --- Maintenance / System ---
        $table->addColumn('maintenance_mode', 'boolean', ['default' => false])
              ->addColumn('auto_passage', 'boolean', ['default' => false])
              ->addColumn('auto_passage_date', 'date', ['null' => true])
              ->addColumn('exercise_database_name', 'string', ['null' => true]);

        // --- Print Settings ---
        $table->addColumn('print_order_date', 'boolean', ['default' => false])
              ->addColumn('print_product_details', 'boolean', ['default' => false])
              ->addColumn('print_totals', 'boolean', ['default' => false])
              ->addColumn('print_company_logo', 'boolean', ['default' => false])
              ->addColumn('print_company_info', 'boolean', ['default' => false])
              ->addColumn('print_footer_note', 'string', ['null' => true]);

        // --- Include Options ---
        $table->addColumn('include_barcode', 'boolean', ['default' => false])
              ->addColumn('include_qr_code', 'boolean', ['default' => false])
              ->addColumn('include_product_name', 'boolean', ['default' => true])
              ->addColumn('include_price', 'boolean', ['default' => true])
              ->addColumn('include_serial_number', 'boolean', ['default' => false]);

        // --- Discount Settings ---
        $table->addColumn('discount_calculation_method', 'integer', ['default' => 1])
              ->addColumn('max_discount_percentage', 'decimal', ['precision' => 5, 'scale' => 2, 'default' => 0]);

        // --- Timestamps ---
        $table->addTimestamps()
              ->create();
    }
}
