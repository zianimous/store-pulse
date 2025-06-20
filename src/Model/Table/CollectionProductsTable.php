<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * CollectionProducts Model
 *
 * @property \App\Model\Table\CollectionsTable&\Cake\ORM\Association\BelongsTo $Collections
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 *
 * @method \App\Model\Entity\CollectionProduct newEmptyEntity()
 * @method \App\Model\Entity\CollectionProduct newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\CollectionProduct> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\CollectionProduct get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\CollectionProduct findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\CollectionProduct patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\CollectionProduct> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\CollectionProduct|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\CollectionProduct saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\CollectionProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CollectionProduct>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CollectionProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CollectionProduct> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CollectionProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CollectionProduct>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\CollectionProduct>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\CollectionProduct> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class CollectionProductsTable extends Table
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

        $this->setTable('collection_products');

        $this->addBehavior('Timestamp');
        $this->setPrimaryKey(['collection_id', 'product_id']);

        $this->belongsTo('Collections', [
            'foreignKey' => 'collection_id',
            'joinType' => 'INNER',
        ]);
        
        $this->belongsTo('Products', [
            'foreignKey' => 'product_id',
            'joinType' => 'INNER',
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
            ->uuid('collection_id')
            ->notEmptyString('collection_id');

        $validator
            ->integer('product_id')
            ->notEmptyString('product_id');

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
        $rules->add($rules->existsIn('collection_id', 'Collections'), ['errorField' => 'collection_id']);
        $rules->add($rules->existsIn('product_id', 'Products'), ['errorField' => 'product_id']);

        return $rules;
    }
}
