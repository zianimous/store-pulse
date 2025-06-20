<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Products Model
 *
 * @property \App\Model\Table\SuppliersTable&\Cake\ORM\Association\BelongsTo $Suppliers
 * @property \App\Model\Table\ProductCategoriesTable&\Cake\ORM\Association\BelongsTo $ProductCategories
 * @property \App\Model\Table\ProductBrandsTable&\Cake\ORM\Association\BelongsTo $ProductBrands
 * @property \App\Model\Table\ProductModelsTable&\Cake\ORM\Association\BelongsTo $ProductModels
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\BelongsToMany $Orders
 *
 * @method \App\Model\Entity\Product newEmptyEntity()
 * @method \App\Model\Entity\Product newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Product> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Product get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Product findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Product patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Product> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Product|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Product saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Product>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Product>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Product>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Product> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Product>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Product>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Product>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Product> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductsTable extends Table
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

        $this->setTable('products');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->belongsTo('Stores', [
            'foreignKey' => 'store_id',
            'joinType' => 'INNER',
        ]);
        
        $this->addBehavior('TrackUser');
        $this->addBehavior('StoreAware');
        $this->addBehavior('Josegonzalez/Upload.Upload', [
            'picture' => [ 
                'path' => 'img{DS}products{DS}', 
                'fields' => [
                    'dir' => 'picture_dir', 
                    'size' => 'picture_size', 
                    'type' => 'picture_type' 
                ],
                'filesystem' => [
                    'root' => WWW_ROOT 
                ]
            ]
        ]);

        $this->belongsTo('Suppliers', [
            'foreignKey' => 'supplier_id',
        ]);

        $this->belongsTo('ProductCategories', [
            'foreignKey' => 'category_id',
        ]);
        $this->belongsTo('ProductModels', [
            'foreignKey' => 'model_id',
        ]);

        $this->belongsTo('ProductBrands', [
            'foreignKey' => 'brand_id',
        ]);
        $this->hasMany('ProductsOrders', [
            'foreignKey' => 'product_id',
        ]);
        $this->belongsToMany('Orders', [
            'foreignKey' => 'product_id',
            'targetForeignKey' => 'order_id',
            'joinTable' => 'products_orders',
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
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
        ->allowEmptyFile('photo');

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->integer('quantity')
            ->requirePresence('quantity', 'create')
            ->notEmptyString('quantity');

        $validator
            ->decimal('price')
            ->requirePresence('price', 'create')
            ->notEmptyString('price');

        $validator
            ->decimal('last_buy_price')
            ->allowEmptyString('last_buy_price');

        $validator
            ->integer('supplier_id')
            ->allowEmptyString('supplier_id');

        $validator
            ->integer('category_id')
            ->allowEmptyString('category_id');

        $validator
            ->integer('brand_id')
            ->allowEmptyString('brand_id');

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
        $rules->add($rules->existsIn('supplier_id', 'Suppliers'), ['errorField' => 'supplier_id']);

        return $rules;
    }

    function getStockValue() {
        $stockValue = [
            'totalPrices' => 0,
            'totalQuantities' => 0,
        ];
        $products = $this->find('all')->select(['quantity', 'last_buy_price', 'pmp'])->toArray();
        foreach ($products as $product) {
            $stockValue['totalPrices'] += floatval($product->quantity) * floatval(
                !empty($product->pmp) ? $product->pmp : $product->last_buy_price
            );
            $stockValue['totalQuantities'] += floatval($product->quantity);
        }
        return $stockValue;
    }

    function getProductsListWithBrandsAndModelAndCatgories() {
        $products = $this->find('all')->contain(['ProductBrands', 'ProductCategories'])->toArray();
        $productsList = [];
        foreach ($products as $product) {
            $productsList[$product->id] = !empty($product->product_category) ? $product->product_category->category_name . " " : "";
            $productsList[$product->id] .= !empty($product->product_brand) ? $product->product_brand->brand_name . " ": "";
            $productsList[$product->id] .= $product->name . " ";
            $productsList[$product->id] .= $product->ean_13;
        }
        
        return $productsList;
    }

    function getProductPmp($productId) {
        $product = $this->get($productId);
        return !empty($product->pmp) ? $product->pmp : $product->last_buy_price;

    }

    function updateProductQuantity($productId, $addQuantity = null, $subQuantity = null) {
        if (!empty($productId) && is_numeric($productId)) {
            $product = $this->get($productId);
            if (!empty($addQuantity)) {
                $product->quantity += $addQuantity;
            }elseif (!empty($subQuantity)) {
                $product->quantity -= $subQuantity;
            }
            return ($this->save($product));
        }
        
    }

}
