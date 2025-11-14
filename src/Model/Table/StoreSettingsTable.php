<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * StoreSettings Model
 *
 * @method \App\Model\Entity\StoreSetting newEmptyEntity()
 * @method \App\Model\Entity\StoreSetting newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\StoreSetting> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\StoreSetting get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\StoreSetting findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\StoreSetting patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\StoreSetting> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\StoreSetting|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\StoreSetting saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\StoreSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StoreSetting>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StoreSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StoreSetting> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StoreSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StoreSetting>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StoreSetting>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StoreSetting> deleteManyOrFail(iterable $entities, array $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class StoreSettingsTable extends Table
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

        $this->setTable('store_settings');
        $this->setDisplayField('store_id');
        $this->setPrimaryKey('store_id');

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
            ->scalar('default_timezone')
            ->maxLength('default_timezone', 255)
            ->allowEmptyString('default_timezone');

        $validator
            ->scalar('currency')
            ->maxLength('currency', 10)
            ->allowEmptyString('currency');

        $validator
            ->scalar('contact_email')
            ->maxLength('contact_email', 255)
            ->allowEmptyString('contact_email');

        $validator
            ->scalar('slogan')
            ->maxLength('slogan', 255)
            ->allowEmptyString('slogan');

        $validator
            ->scalar('name_in_header')
            ->maxLength('name_in_header', 255)
            ->allowEmptyString('name_in_header');

        $validator
            ->scalar('company_name')
            ->maxLength('company_name', 255)
            ->allowEmptyString('company_name');

        $validator
            ->scalar('company_logo')
            ->maxLength('company_logo', 255)
            ->allowEmptyString('company_logo');

        $validator
            ->scalar('company_address')
            ->maxLength('company_address', 255)
            ->allowEmptyString('company_address');

        $validator
            ->scalar('company_phone')
            ->maxLength('company_phone', 255)
            ->allowEmptyString('company_phone');

        $validator
            ->boolean('maintenance_mode')
            ->allowEmptyString('maintenance_mode');

        $validator
            ->boolean('auto_passage')
            ->allowEmptyString('auto_passage');

        $validator
            ->date('auto_passage_date')
            ->allowEmptyDate('auto_passage_date');

        $validator
            ->scalar('exercise_database_name')
            ->maxLength('exercise_database_name', 255)
            ->allowEmptyString('exercise_database_name');

        $validator
            ->boolean('print_order_date')
            ->allowEmptyString('print_order_date');

        $validator
            ->boolean('print_product_details')
            ->allowEmptyString('print_product_details');

        $validator
            ->boolean('print_totals')
            ->allowEmptyString('print_totals');

        $validator
            ->boolean('print_company_logo')
            ->allowEmptyString('print_company_logo');

        $validator
            ->boolean('print_company_info')
            ->allowEmptyString('print_company_info');

        $validator
            ->scalar('print_footer_note')
            ->maxLength('print_footer_note', 255)
            ->allowEmptyString('print_footer_note');

        $validator
            ->boolean('include_barcode')
            ->allowEmptyString('include_barcode');

        $validator
            ->boolean('include_qr_code')
            ->allowEmptyString('include_qr_code');

        $validator
            ->boolean('include_product_name')
            ->allowEmptyString('include_product_name');

        $validator
            ->boolean('include_price')
            ->allowEmptyString('include_price');

        $validator
            ->boolean('include_serial_number')
            ->allowEmptyString('include_serial_number');

        $validator
            ->integer('discount_calculation_method')
            ->allowEmptyString('discount_calculation_method');

        $validator
            ->decimal('max_discount_percentage')
            ->allowEmptyString('max_discount_percentage');

        // Theme fields
        $validator
            ->scalar('theme')
            ->maxLength('theme', 100)
            ->allowEmptyString('theme');

        $validator
            ->scalar('theme_primary_color')
            ->maxLength('theme_primary_color', 20)
            ->allowEmptyString('theme_primary_color');

        $validator
            ->scalar('theme_secondary_color')
            ->maxLength('theme_secondary_color', 20)
            ->allowEmptyString('theme_secondary_color');

        $validator
            ->scalar('theme_background_color')
            ->maxLength('theme_background_color', 20)
            ->allowEmptyString('theme_background_color');

        $validator
            ->scalar('theme_text_color')
            ->maxLength('theme_text_color', 20)
            ->allowEmptyString('theme_text_color');

        $validator
            ->scalar('theme_button_color')
            ->maxLength('theme_button_color', 20)
            ->allowEmptyString('theme_button_color');

        return $validator;
    }
}
