<?php

/**
 * @var \App\View\AppView $this
 */
$columns[] = "actions";
$actionId = $this->request->getParam('pass.0'); 
?>

<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __("$entityName list") ?></h6>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div class="row">
                <div class="col">
                    <a id="add-info" type="link" href="<?= $this->Url->build(['action' => 'add', ($actionId) ?? '' ]) ?>" class="btn btn-info btn-icon-split">
                        <span class="icon text-white-50">
                            <i class="fas fa-plus"></i>
                        </span>
                        <span class="text"><?= __('Add') ?></span>
                    </a>
                    <?php if ($entityName == "Order") { ?>
                        <a id="sales-journal-info" type="link" href="<?= $this->Url->build(['action' => 'salesJournal']) ?>" class="btn btn-success btn-icon-split">
                            <span class="icon text-white-50">
                                <i class="fas fa-chart-line"></i>
                            </span>
                            <span class="text"><?= __('Sales Journal') ?></span>
                        </a>
                    <?php } ?>
                    <?php if ($entityName == "Product") { ?>
                        <a id="print-ticket" type="link" class="btn btn-primary btn-icon-split" style="display: none;">
                            <span class="icon text-white-50">
                                <i class="fas fa-print"></i>
                            </span>
                            <span class="text"><?= __('Print Ticket') ?></span>
                        </a>

                    <?php } ?>
                    <a id="delete-info" type="link" class="btn btn-danger btn-icon-split">
                        <span class="icon text-white-50">
                            <i class="fas fa-trash-alt"></i>
                        </span>
                        <span class="text"><?= __('Delete') ?></span>
                    </a>
                </div>
            </div>
            <hr>

            <table id="<?= strToLower($entityName) ?>-data-table" class="table">
                <thead>
                    <tr>
                        <?php
                        $index = 0;
                        foreach ($columns as $column) :
                            if ($index == 0) { ?>
                                <th><input type="checkbox" class="select-checkbox" id="select-all"> </th>
                            <?php } else { ?>
                                <th><?= $this->DataTableView->extractHeaderNameFromColumn($column) ?></th>
                            <?php }
                            $index++ ?>
                        <?php endforeach; ?>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
<?php
echo $this->element('data-table-script', [
    'columns' => $columns,
    'enitityName' => strToLower($entityName),
]);
?>