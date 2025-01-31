<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * ProductModels Model
 *
 * @property \App\Model\Table\ProductBrandsTable&\Cake\ORM\Association\BelongsTo $ProductBrands
 * @property \App\Model\Table\ProductCategoriesTable&\Cake\ORM\Association\BelongsTo $ProductCategories
 * 
 * @method \App\Model\Entity\ProductModel newEmptyEntity()
 * @method \App\Model\Entity\ProductModel newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductModel> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\ProductModel get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\ProductModel findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\ProductModel patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\ProductModel> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\ProductModel|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\ProductModel saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\ProductModel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductModel>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductModel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductModel> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductModel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductModel>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\ProductModel>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\ProductModel> deleteManyOrFail(iterable $entities, array $options = [])
 */
class ProductModelsTable extends Table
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

        $this->setTable('product_models');
        $this->setDisplayField('model_name');
        $this->setPrimaryKey('id');
        
        $this->addBehavior('TrackUser');

        $this->belongsTo('ProductBrands', [
            'foreignKey' => 'brand_id',
        ]);

        $this->belongsTo('ProductCategories', [
            'foreignKey' => 'category_id',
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
            ->scalar('model_name')
            ->maxLength('model_name', 150)
            ->requirePresence('model_name', 'create')
            ->notEmptyString('model_name');

        $validator
            ->integer('brand_id')
            ->allowEmptyString('brand_id');

        $validator
            ->dateTime('created_at')
            ->notEmptyDateTime('created_at');

        $validator
            ->dateTime('modified_at')
            ->notEmptyDateTime('modified_at');

        return $validator;
    }

    public function getModelNameWithBrandAndCategory() 
    {
        $modelNames = [];
        $models = $this->find()
            ->contain(['ProductBrands', 'ProductCategories'])
            ->all();

        foreach ($models as $model) {
            $modelNames[$model->id] = 
                (!empty($model->product_category->category_name) ? $model->product_category->category_name : '' ) . ' ' . 
                (!empty($model->product_brand->brand_name) ? $model->product_brand->brand_name : '' ) . ' ' . 
                $model->model_name;
        }
        return $modelNames;
            
    }

    public function getModelBrandIdAndCategoryId($modelId) 
    {
        $model = !empty($modelId) && is_numeric($modelId) ? $this->get($modelId) : [];
        $info['brandId'] = !empty($model) ? $model->brand_id : null;
        $info['categoryId'] = !empty($model) ? $model->category_id : null;
        return $info;
    }
}
