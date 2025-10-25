<?php
/**
 * @var \App\View\AppView $this
 * @var array $columns
 * @var string $entityName
 * @var array $associatedDatas
 */
$columns[] = 'actions';

// $translatedColumns = $this->Gridify->translateColumns($columns);
?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <div class="row">
            <div class="col-sm-11">
                <h6 class="m-0 font-weight-bold text-primary"><?= __("$entityName list") ?></h6>
            </div>
            <div class="col-sm-1 text-end">
                <i class="fas fa-sliders-h" title="<?= __('Filter') ?>" style="cursor: pointer;" data-bs-toggle="modal" data-bs-target="#filterModal"></i>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="table-responsive w-100">
            <table id="<?= strtolower($entityName) ?>-data-table" class="table table-striped table-bordered w-100">
                <thead>
                    <tr>
                        <?php foreach ($columns as $index => $column): ?>
                            <?php if ($index === 0): ?>
                                <th><input type="checkbox" class="select-checkbox" id="select-all"></th>
                            <?php else: ?>
                                <th><?= $this->DataTableView->extractHeaderNameFromColumn($column) ?></th>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>


<?= $this->Html->script('Gridify.gridify', ['plugin' => 'Gridify']) ?>
<script>
    $(document).ready(function() {
        new Gridify('#<?= strtolower($entityName) ?>-data-table', {
            columns: <?= json_encode($columns) ?>,
            ajaxUrl: "<?= $this->Url->build(['action' => 'ajaxData']) ?>",
            entityName: "<?= strtolower($entityName) ?>",
            associatedDatas: <?= json_encode($associatedDatas) ?>,
            csrfToken: "<?= $this->request->getAttribute('csrfToken') ?>"
        });
    });
</script>
