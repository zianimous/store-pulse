<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Order Entity
 *
 * @property int $id
 * @property int|null $customer_id
 * @property int|null $supplier_id
 * @property int|null $order_status_id
 * @property int|null $tax_id
 * @property int|null $order_type
 * @property \Cake\I18n\Date $order_date
 * @property string $total_quantity
 * @property string $total_ht
 * @property string $total_tva
 * @property string $total_ttc
 * @property string $total_discount
 * @property string $remaining
 * @property \Cake\I18n\DateTime|null $created_at
 * @property \Cake\I18n\DateTime|null $modified_at
 *
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\Supplier $supplier
 * @property \App\Model\Entity\Product[] $products
 */
class Order extends Entity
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
        'customer_id' => true,
        'supplier_id' => true,
        'order_status_id' => true,
        'tax_id' => true,
        'order_type' => true,
        'order_date' => true,
        'total_quantity' => true,
        'total_ht' => true,
        'total_tva' => true,
        'total_ttc' => true,
        'total_discount' => true,
        'remaining' => true,
        'created_at' => true,
        'modified_at' => true,
        'customer' => true,
        'supplier' => true,
        'products' => true,
    ];
}
