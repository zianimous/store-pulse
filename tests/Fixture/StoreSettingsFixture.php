<?php
declare(strict_types=1);

namespace App\Test\Fixture;

use Cake\TestSuite\Fixture\TestFixture;

/**
 * StoreSettingsFixture
 */
class StoreSettingsFixture extends TestFixture
{
    /**
     * Init method
     *
     * @return void
     */
    public function init(): void
    {
        $this->records = [
            [
                'store_id' => 'b53d7c53-3b50-447a-b14c-7957fa4f7793',
                'default_timezone' => 'Lorem ipsum dolor sit amet',
                'currency' => 'Lorem ip',
                'contact_email' => 'Lorem ipsum dolor sit amet',
                'slogan' => 'Lorem ipsum dolor sit amet',
                'name_in_header' => 'Lorem ipsum dolor sit amet',
                'company_name' => 'Lorem ipsum dolor sit amet',
                'company_logo' => 'Lorem ipsum dolor sit amet',
                'company_address' => 'Lorem ipsum dolor sit amet',
                'company_phone' => 'Lorem ipsum dolor sit amet',
                'maintenance_mode' => 1,
                'auto_passage' => 1,
                'auto_passage_date' => '2025-04-21',
                'exercise_database_name' => 'Lorem ipsum dolor sit amet',
                'print_order_date' => 1,
                'print_product_details' => 1,
                'print_totals' => 1,
                'print_company_logo' => 1,
                'print_company_info' => 1,
                'print_footer_note' => 'Lorem ipsum dolor sit amet',
                'include_barcode' => 1,
                'include_qr_code' => 1,
                'include_product_name' => 1,
                'include_price' => 1,
                'include_serial_number' => 1,
                'discount_calculation_method' => 1,
                'max_discount_percentage' => 1.5,
                'created' => 1745264782,
                'modified' => 1745264782,
            ],
        ];
        parent::init();
    }
}
