<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Product Entity
 *
 * @property int $id
 * @property string $name
 * @property string|null $picture
 * @property string|null $picture_dir
 * @property int|null $picture_size
 * @property string|null $picture_type
 * @property string|null $description
 * @property int $quantity
 * @property string $price
 * @property string $pmp
 * @property string $color
 * @property string|null $last_buy_price
 * @property int|null $supplier_id
 * @property int|null $category_id
 * @property int|null $brand_id
 * @property int|null $model_id
 * @property \Cake\I18n\DateTime|null $created_at
 * @property \Cake\I18n\DateTime|null $modified_at
 *
 * @property \App\Model\Entity\Supplier $supplier
 * @property \App\Model\Entity\Order[] $orders
 */
class Product extends Entity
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
        'name' => true,
        'picture' => true,
        'picture_dir' => true,
        'picture_size' => true,
        'picture_type' => true,
        'description' => true,
        'quantity' => true,
        'price' => true,
        'pmp' => true,
        'color' => true,
        'last_buy_price' => true,
        'supplier_id' => true,
        'category_id' => true,
        'brand_id' => true,
        'store_id' => true,
        'model_id' => true,
        'product_id_before_import' => true,
        'created_at' => true,
        'modified_at' => true,
        'supplier' => true,
        'orders' => true,
    ];
}
