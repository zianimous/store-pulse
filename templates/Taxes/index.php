<?php
/**
 * @var \App\View\AppView $this
 */

echo $this->element('Gridify.gridify-table', [
    'columns' => $columns,
    'entityName' => 'Tax', // or your entity
    'associatedDatas' => $associatedDatas ?? []
]);

?>