<?php
declare(strict_types=1);

namespace App\Model\Behavior;

use ArrayObject;
use Cake\ORM\Behavior;
use Cake\ORM\Table;
use Cake\Event\EventInterface;
use Cake\Utility\Text;
use Cake\Datasource\EntityInterface;

class UuidBehavior extends Behavior
{
    protected array $_defaultConfig = [
        'fields' => ['id'], // default field to fill with UUID
    ];

    public function beforeSave(EventInterface $event, EntityInterface $entity, ArrayObject $options): void
    {
        foreach ($this->getConfig('fields') as $field) {
            if ($entity->isNew() && empty($entity->get($field))) {
                $entity->set($field, Text::uuid());
            }
        }
    }
}
