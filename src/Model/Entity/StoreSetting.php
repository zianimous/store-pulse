<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * StoreSetting Entity
 *
 * @property string $store_id
 * @property string|null $default_timezone
 * @property string|null $currency
 * @property string|null $contact_email
 * @property string|null $slogan
 * @property string|null $name_in_header
 * @property string|null $company_name
 * @property string|null $company_logo
 * @property string|null $company_address
 * @property string|null $company_phone
 * @property bool|null $maintenance_mode
 * @property bool|null $auto_passage
 * @property \Cake\I18n\Date|null $auto_passage_date
 * @property string|null $exercise_database_name
 * @property bool|null $print_order_date
 * @property bool|null $print_product_details
 * @property bool|null $print_totals
 * @property bool|null $print_company_logo
 * @property bool|null $print_company_info
 * @property string|null $print_footer_note
 * @property bool|null $include_barcode
 * @property bool|null $include_qr_code
 * @property bool|null $include_product_name
 * @property bool|null $include_price
 * @property bool|null $include_serial_number
 * @property int|null $discount_calculation_method
 * @property string|null $max_discount_percentage
 * @property \Cake\I18n\DateTime $created
 * @property \Cake\I18n\DateTime|null $modified
 */
class StoreSetting extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array<string, bool>
     */
    protected array $_accessible = [
        'default_timezone' => true,
        'currency' => true,
        'contact_email' => true,
        'slogan' => true,
        'name_in_header' => true,
        'company_name' => true,
        'company_logo' => true,
        'company_address' => true,
        'company_phone' => true,
        'maintenance_mode' => true,
        'auto_passage' => true,
        'auto_passage_date' => true,
        'exercise_database_name' => true,
        'print_order_date' => true,
        'print_product_details' => true,
        'print_totals' => true,
        'print_company_logo' => true,
        'print_company_info' => true,
        'print_footer_note' => true,
        'include_barcode' => true,
        'include_qr_code' => true,
        'include_product_name' => true,
        'include_price' => true,
        'include_serial_number' => true,
        'discount_calculation_method' => true,
        'max_discount_percentage' => true,
        'created' => true,
        'modified' => true,
    ];
}
