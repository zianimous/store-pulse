<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Taxes Model
 *
 * @method \App\Model\Entity\Tax newEmptyEntity()
 * @method \App\Model\Entity\Tax newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Tax> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Tax get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Tax findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Tax patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Tax> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Tax|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Tax saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Tax>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Tax>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Tax>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Tax> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Tax>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Tax>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Tax>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Tax> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class TaxesTable extends Table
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

        $this->setTable('taxes');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->decimal('rate')
            ->requirePresence('rate', 'create')
            ->notEmptyString('rate');

        return $validator;
    }

    function getTaxesList() {
        $taxesList = $this->find('all')->toArray();
        $newTaxesList = [];
        foreach ($taxesList as $tax) {
            $newTaxesList[$tax->id] = $tax->rate; 
        }
        return $newTaxesList;
    }
}
