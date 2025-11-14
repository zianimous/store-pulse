<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Stores Model
 *
 * @property \App\Model\Table\UsersTable&\Cake\ORM\Association\BelongsTo $Users
 * @property \App\Model\Table\AddressesTable&\Cake\ORM\Association\HasMany $Addresses
 * @property \App\Model\Table\ContactsTable&\Cake\ORM\Association\HasMany $Contacts
 * @property \App\Model\Table\CustomersTable&\Cake\ORM\Association\HasMany $Customers
 * @property \App\Model\Table\OrdersTable&\Cake\ORM\Association\HasMany $Orders
 * @property \App\Model\Table\ProductBrandsTable&\Cake\ORM\Association\HasMany $ProductBrands
 * @property \App\Model\Table\ProductCategoriesTable&\Cake\ORM\Association\HasMany $ProductCategories
 * @property \App\Model\Table\ProductModelsTable&\Cake\ORM\Association\HasMany $ProductModels
 * @property \App\Model\Table\ProductsTable&\Cake\ORM\Association\HasMany $Products
 * @property \App\Model\Table\ProductsOrdersTable&\Cake\ORM\Association\HasMany $ProductsOrders
 * @property \App\Model\Table\SuppliersTable&\Cake\ORM\Association\HasMany $Suppliers
 * @property \App\Model\Table\TaxesTable&\Cake\ORM\Association\HasMany $Taxes
 * @property \App\Model\Table\CollectionsTable&\Cake\ORM\Association\HasMany $Collections
 *
 * @method \App\Model\Entity\Store newEmptyEntity()
 * @method \App\Model\Entity\Store newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\Store> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Store get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\Store findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\Store patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\Store> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\Store|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\Store saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\Store>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Store>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Store>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Store> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Store>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Store>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\Store>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\Store> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class StoresTable extends Table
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

        $this->setTable('stores');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');
        $this->addBehavior('Josegonzalez/Upload.Upload', [
            'logo' => [
                'path' => 'img{DS}stores{DS}logos{DS}',
                'fields' => [
                    'dir' => 'logo_dir',
                    'size' => 'logo_size',
                    'type' => 'logo_type',
                ],
                'filesystem' => [
                    'root' => WWW_ROOT
                ]
            ],
            'cover' => [
                'path' => 'img{DS}stores{DS}covers{DS}',
                'fields' => [
                    'dir' => 'cover_dir',
                    'size' => 'cover_size',
                    'type' => 'cover_type',
                ],
                'filesystem' => [
                    'root' => WWW_ROOT
                ]
            ]
        ]);


        $this->belongsTo('Users', [
            'foreignKey' => 'user_id',
            'joinType' => 'INNER',
        ]);
        $this->hasMany('Addresses', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('Contacts', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('Customers', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('Orders', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('ProductBrands', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('ProductCategories', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('ProductModels', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('Products', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('ProductsOrders', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('Suppliers', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('Taxes', [
            'foreignKey' => 'store_id',
        ]);
        $this->hasMany('Collections', [
            'foreignKey' => 'store_id',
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
            ->uuid('user_id')
            ->notEmptyString('user_id');

        $validator
            ->scalar('name')
            ->maxLength('name', 150)
            ->requirePresence('name', 'create')
            ->notEmptyString('name');

        $validator
            ->scalar('slug')
            ->maxLength('slug', 150)
            ->allowEmptyString('slug')
            ->add('slug', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('description')
            ->allowEmptyString('description');

        $validator
            ->allowEmptyFile('logo');

        $validator
            ->allowEmptyFile('cover');

        $validator
            ->scalar('primary_color')
            ->maxLength('primary_color', 20)
            ->allowEmptyString('primary_color');

        $validator
            ->scalar('currency')
            ->maxLength('currency', 10)
            ->allowEmptyString('currency');

        $validator
            ->scalar('custom_domain')
            ->maxLength('custom_domain', 255)
            ->allowEmptyString('custom_domain')
            ->add('custom_domain', 'unique', ['rule' => 'validateUnique', 'provider' => 'table']);

        $validator
            ->scalar('timezone')
            ->maxLength('timezone', 100)
            ->allowEmptyString('timezone');

        $validator
            ->boolean('is_active')
            ->allowEmptyString('is_active');

        $validator
            ->scalar('type')
            ->maxLength('type', 255)
            ->requirePresence('type', 'create')
            ->notEmptyString('type');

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
        $rules->add($rules->isUnique(['slug']), ['errorField' => 'slug']);
        $rules->add($rules->isUnique(['custom_domain'], ['allowMultipleNulls' => true]), ['errorField' => 'custom_domain']);
        $rules->add($rules->existsIn('user_id', 'Users'), ['errorField' => 'user_id']);

        return $rules;
    }
}
