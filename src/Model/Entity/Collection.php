<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Collection Entity
 *
 * @property string $id
 * @property string $store_id
 * @property string $title
 * @property string|null $banner
 * @property string|null $description
 * @property bool|null $is_active
 * @property bool|null $banner_has_full_info
 * @property \Cake\I18n\DateTime|null $created
 * @property \Cake\I18n\DateTime|null $modified
 *
 * @property \App\Model\Entity\Store $store
 * @property \App\Model\Entity\CollectionProduct[] $collection_products
 */
class Collection extends Entity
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
        'store_id' => true,
        'title' => true,
        'banner' => true,
        'description' => true,
        'is_active' => true,
        'banner_has_full_info' => true,
        'created' => true,
        'modified' => true,
        'store' => true,
        'collection_products' => true,
    ];
}
