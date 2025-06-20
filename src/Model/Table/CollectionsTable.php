<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Collections Model
 *
 * @property \App\Model\Table\StoresTable&\Cake\ORM\Association\BelongsTo $Stores
 * @property \App\Model\Table\CollectionProductsTable&\Cake\ORM\Association\HasMany $CollectionProducts
 *
 * @method \App\Model\Entity\Collection newEmptyEntity()
 * @method \App\Model\Entity\Collection newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Collection> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Collection get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Collection findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Collection patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Collection> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Collection|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Collection saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Collection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Collection>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Collection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Collection> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Collection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Collection>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Collection>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Collection> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CollectionsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('collections');
        $this->setDisplayField('title');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('Josegonzalez/Upload.Upload', [
            'banner' => [
                'path' => 'img{DS}collections{DS}',
                'fields' => [
                    'dir' => 'banner_dir',
                    'size' => 'banner_size',
                    'type' => 'banner_type'
                ],
                'filesystem' => [
                    'root' => WWW_ROOT
                ]
            ]
        ]);

        $this->belongsTo('Stores', [
            'foreignKey' => 'store_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('CollectionProducts', [
            'foreignKey' => 'collection_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->uuid('store_id')
            ->notEmptyString('store_id');

    $validator->add('banner', 'file', [
                'rule' => ['mimeType', ['image/jpeg', 'image/png']],
                'message' => 'Please upload a valid image (JPG or PNG)',
            ])
            ->add('banner', 'fileSize', [
                'rule' => ['fileSize', '<=', '5MB'],
                'message' => 'Image must be less than 5MB',
            ]);

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->boolean('is_active')
            ->allowEmptyString('is_active');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param \Cake\ORM\RulesChecker $rules The rules object to be modified.
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->existsIn('store_id', 'Stores'), ['errorField' => 'store_id']);

        return $rules;
    }
}
