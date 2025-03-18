<?php
/**
 * @var \App\View\AppView $this
 */
 $actionId = $this->request->getParam('pass.0');
 if ($actionId == 2) {
    $nameColumn = ['name' => 'customer', 'label' => __('Customer'), 'type' => 'text'];
 } elseif ($actionId == 1){
    $nameColumn = ['name' => 'supplier', 'label' => __('Supplier'), 'type' => 'text'];
 }
 $searchFieldsArray = [
    $nameColumn,
    ['name' => 'date1', 'label' => 'Date from', 'type' => 'date'],
    ['name' => 'date2', 'label' => 'Date to', 'type' => 'date']
];
?>

<?php
    echo $this->element('index-table', [
        'entityName' => 'Order',
        'actionId' =>  $actionId,
        'searchFieldsArray' =>  $searchFieldsArray
    ]);
?>