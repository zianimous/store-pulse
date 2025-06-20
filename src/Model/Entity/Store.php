<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Store Entity
 *
 * @property int $id
 * @property string $user_id
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property string|null $logo_url
 * @property string|null $cover_image_url
 * @property string|null $primary_color
 * @property string|null $currency
 * @property string|null $custom_domain
 * @property string|null $timezone
 * @property bool|null $is_active
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 * @property string $type
 *
 * @property \App\Model\Entity\User $user
 * @property \App\Model\Entity\Address[] $addresses
 * @property \App\Model\Entity\Contact[] $contacts
 * @property \App\Model\Entity\Customer[] $customers
 * @property \App\Model\Entity\Order[] $orders
 * @property \App\Model\Entity\ProductBrand[] $product_brands
 * @property \App\Model\Entity\ProductCategory[] $product_categories
 * @property \App\Model\Entity\ProductModel[] $product_models
 * @property \App\Model\Entity\Product[] $products
 * @property \App\Model\Entity\ProductsOrder[] $products_orders
 * @property \App\Model\Entity\Supplier[] $suppliers
 * @property \App\Model\Entity\Tax[] $taxes
 */
class Store extends Entity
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
        'user_id' => true,
        'name' => true,
        'slug' => true,
        'description' => true,
        'logo_url' => true,
        'cover_image_url' => true,
        'primary_color' => true,
        'currency' => true,
        'custom_domain' => true,
        'timezone' => true,
        'is_active' => true,
        'created' => true,
        'modified' => true,
        'type' => true,
        'user' => true,
        'addresses' => true,
        'contacts' => true,
        'customers' => true,
        'orders' => true,
        'product_brands' => true,
        'product_categories' => true,
        'product_models' => true,
        'products' => true,
        'products_orders' => true,
        'suppliers' => true,
        'taxes' => true,
    ];
}
