<?php
declare(strict_types=1);

namespace App\Model\Behavior;

use Cake\ORM\Behavior;
use Cake\Event\EventInterface;
use ArrayObject;
use Cake\ORM\Entity;
use Cake\ORM\Table;

/**
 * TrackUser behavior
 */
class TrackUserBehavior extends Behavior
{
    public function beforeSave(EventInterface $event, Entity $entity, ArrayObject $options)
    {
        if (!empty($options['userId'])) {
            // Set 'created_by' only if it's a new entity
            if ($entity->isNew() && $entity->has('created_by') === false) {
                $entity->set('created_by', $options['userId']);
            }
            // Always update 'edited_by'
            $entity->set('edited_by', $options['userId']);
        }
    }
}
