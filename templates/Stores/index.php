<?php
/**
 * @var \App\View\AppView $this
 */
$searchFieldsArray = [

];

?>
<?php
    echo $this->element('index-table', [
        'entityName' => 'Product',
        'searchFieldsArray' => $searchFieldsArray
    ]);

?>