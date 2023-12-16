<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * ProductModel Entity
 *
 * @property int $id
 * @property string $model_name
 * @property int|null $brand_id
 * @property int|null $category_id
 * @property \Cake\I18n\DateTime $created_at
 * @property \Cake\I18n\DateTime $modified_at
 */
class ProductModel extends Entity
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
        'model_name' => true,
        'brand_id' => true,
        'category_id' => true,
        'created_at' => true,
        'modified_at' => true,
    ];
}
