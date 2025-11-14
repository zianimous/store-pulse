<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * CartItem Entity
 *
 * @property string $id
 * @property string $cart_id
 * @property int $product_id
 * @property int|null $quantity
 * @property string $price
 * @property \Cake\I18n\DateTime|null $created
 *
 * @property \App\Model\Entity\Cart $cart
 * @property \App\Model\Entity\Product $product
 */
class CartItem extends Entity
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
        'cart_id' => true,
        'product_id' => true,
        'quantity' => true,
        'price' => true,
        'created' => true,
        'cart' => true,
        'product' => true,
    ];
}
