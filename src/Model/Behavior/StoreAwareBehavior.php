<?php
namespace App\Model\Behavior;

use ArrayObject;
use Cake\Event\EventInterface;
use Cake\ORM\Behavior;
use Cake\ORM\Entity;

class StoreAwareBehavior extends Behavior
{
    public function beforeSave(EventInterface $event, Entity $entity, ArrayObject $options): void
    {
        // Only set store_id if it's present in the entity and not yet assigned
        if ($entity->isNew() && $entity->isAccessible('store_id') && empty($entity->get('store_id'))) {
            $storeId = $this->_getStoreIdFromSession();
            if ($storeId !== null) {
                $entity->set('store_id', $storeId);
            }
        }
    }

    protected function _getStoreIdFromSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['store_id'] ?? null;
    }
}
