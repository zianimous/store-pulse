<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Address Entity
 *
 * @property int $id
 * @property int|null $customer_id
 * @property int|null $supplier_id
 * @property string|null $street
 * @property string|null $street2
 * @property string|null $city
 * @property string|null $state
 * @property string|null $postal_code
 * @property string|null $country
 * @property bool|null $is_default
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime|null $updated_at
 *
 * @property \App\Model\Entity\Customer $customer
 * @property \App\Model\Entity\Supplier $supplier
 */
class Address extends Entity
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
        'street' => true,
        'street2' => true,
        'city' => true,
        'state' => true,
        'postal_code' => true,
        'country' => true,
        'is_default' => true,
        'created_at' => true,
        'updated_at' => true,
        'customer' => true,
        'supplier' => true,
    ];
}
