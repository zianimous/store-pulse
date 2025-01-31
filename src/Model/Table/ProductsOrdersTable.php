<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductsOrders Model
 *
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsTo $Orders
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\BelongsTo $Products
 *
 * @method \App\Model\Entity\ProductsOrder newEmptyEntity()
 * @method \App\Model\Entity\ProductsOrder newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductsOrder> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductsOrder get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductsOrder findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductsOrder patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductsOrder> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductsOrder|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductsOrder saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductsOrder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductsOrder>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductsOrder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductsOrder> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductsOrder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductsOrder>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductsOrder>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductsOrder> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductsOrdersTable extends Table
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

        $this->setTable('products_orders');
        $this->setDisplayField('id');
        $this->setPrimaryKey('id');
        
        $this->addBehavior('TrackUser');

        $this->belongsTo('Orders', [
            'foreignKey' => 'order_id',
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
            ->integer('order_id')
            ->notEmptyString('order_id');

        $validator
            ->integer('product_id')
            ->notEmptyString('product_id');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        $validator
            ->integer('pmp')
            ->requirePresence('pmp', 'create')
            ->notEmptyString('pmp');

        $validator
            ->integer('ht')
            ->requirePresence('ht', 'create')
            ->notEmptyString('ht');

        $validator
            ->integer('tva')
            ->requirePresence('tva', 'create')
            ->notEmptyString('tva');

        $validator
            ->integer('ttc')
            ->requirePresence('ttc', 'create')
            ->notEmptyString('ttc');

        $validator
            ->dateTime('created_at')
            ->allowEmptyDateTime('created_at');

        $validator
            ->dateTime('modified_at')
            ->allowEmptyDateTime('modified_at');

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
        $rules->add($rules->existsIn('order_id', 'Orders'), ['errorField' => 'order_id']);
        $rules->add($rules->existsIn('product_id', 'Products'), ['errorField' => 'product_id']);

        return $rules;
    }

    public function getTotalSalesAndTurnover($month = null) 
    {
        $ordersproducts = [];
        if ($month) {
            $monthNumber = date('m', strtotime($month));
            $ordersproducts = $this->find('all')->where(['MONTH(ProductsOrders.created_at)' => $monthNumber])->toArray();
        }else {
            $ordersproducts = $this->find('all')->toArray();
        }
        $totalSales = 0;
        $totalTurnOver = 0;
        if ($ordersproducts) {
            foreach ($ordersproducts as $ordersproduct ) {
                $totalPmp = $ordersproduct->pmp * $ordersproduct->quantity;
                $opTurnOver = $ordersproduct->ttc - $totalPmp;
                $totalSales += $ordersproduct->ttc;
                $totalTurnOver += $opTurnOver;
    
            }
        }
        
        return [
            'totalSales' => $totalSales,
            'totalTurnOver' => $totalTurnOver,
        ];
    }
}
