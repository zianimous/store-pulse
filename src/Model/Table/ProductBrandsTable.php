<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductBrands Model
 *
 * @method \App\Model\Entity\ProductBrand newEmptyEntity()
 * @method \App\Model\Entity\ProductBrand newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductBrand> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductBrand get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductBrand findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductBrand patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductBrand> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductBrand|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductBrand saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductBrand>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductBrand>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductBrand>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductBrand> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductBrand>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductBrand>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductBrand>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductBrand> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductBrandsTable extends Table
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

        $this->setTable('product_brands');
        $this->setDisplayField('brand_name');
        $this->setPrimaryKey('id');
        $this->addBehavior('TrackUser');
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
            ->scalar('brand_name')
            ->maxLength('brand_name', 255)
            ->requirePresence('brand_name', 'create')
            ->notEmptyString('brand_name');

        $validator
            ->scalar('logo')
            ->maxLength('logo', 255)
            ->allowEmptyString('logo');

        $validator
            ->dateTime('created_at')
            ->allowEmptyDateTime('created_at');

        $validator
            ->dateTime('modified_at')
            ->allowEmptyDateTime('modified_at');

        return $validator;
    }
}
