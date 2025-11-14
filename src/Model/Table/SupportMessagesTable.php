<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Table;
use Cake\Validation\Validator;

class SupportMessagesTable extends Table
{
    public function initialize(array $config): void
    {
        parent::initialize($config);
        $this->setTable('support_messages');
        $this->setPrimaryKey('id');
        $this->addBehavior('Timestamp');

        $this->belongsTo('Stores', [
            'foreignKey' => 'store_id',
            'joinType' => 'INNER',
        ]);
    }

    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->integer('store_id')->requirePresence('store_id', 'create')->notEmptyString('store_id');

        $validator
            ->scalar('name')->maxLength('name', 150)->allowEmptyString('name');

        $validator
            ->email('email')->allowEmptyString('email');

        $validator
            ->scalar('subject')->maxLength('subject', 255)->allowEmptyString('subject');

        $validator
            ->scalar('message')->requirePresence('message', 'create')->notEmptyString('message');

        $validator
            ->scalar('status')->maxLength('status', 50)->allowEmptyString('status');

        $validator
            ->boolean('is_read')->allowEmptyString('is_read');

        return $validator;
    }
}

