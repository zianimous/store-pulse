<?php
/**
 * @var \App\View\AppView $this
 */
$searchFieldsArray = [
    ['name' => 'category', 'label' => __('Category'), 'type' => 'text'],
    ['name' => 'model', 'label' => __('Model'), 'type' => 'text'],
    ['name' => 'brand', 'label' => __('Brand'), 'type' => 'text'],
    ['name' => 'price1', 'label' => __('Minimum Price'), 'type' => 'number'],
    ['name' => 'price2', 'label' => __('Maximum Price'), 'type' => 'number'],
    ['name' => 'quantity1', 'label' => __('Minimum Quantity'), 'type' => 'number'],
    ['name' => 'quantity2', 'label' => __('Maximum Quantity'), 'type' => 'number'],
];

?>
<?php
    echo $this->element('index-table', [
        'entityName' => 'Product',
        'searchFieldsArray' => $searchFieldsArray
    ]);

?>