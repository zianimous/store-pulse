<?php

/**
 * @var \App\View\AppView $this
 */
$columns[] = "actions";
$actionId = $this->request->getParam('pass.0');
?>

<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <div class="row">
            <div class="col-sm-11">
                <h6 class="m-0 font-weight-bold text-primary"><?= __("$entityName list") ?></h6>
            </div>
            <div class="col-sm-1">
                <h6 class="m-0 font-weight-bold text-primary text-end">
                    <i class="fas fa-sliders-h" title="<?= __('Filter') ?>" style="cursor: pointer; float: right;" data-toggle="modal" data-target="#filterModal"></i>
                </h6>
            </div>
        </div>

    </div>
    <div class="card-body">
        <div class="table-responsive">
            <div class="row">
                <div class="col">
                    <a id="add-info" type="link" href="<?= $this->Url->build(['action' => 'add', ($actionId) ?? '']) ?>" class="btn btn-info btn-icon-split">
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
                        <a id="add-to-collection" type="link" class="btn btn-primary btn-icon-split" style="display: none;">
                            <span class="icon text-white-50">
                                <i class="fas fa-folder-plus"></i>
                            </span>
                            <span class="text"><?= __('Add To Collection') ?></span>
                        </a>


                    <?php } ?>
                    <?php if ($entityName == "Order") { ?>
                        <a id="change-status" type="link" class="btn btn-primary btn-icon-split" style="display: none;">
                            <span class="icon text-white-50">
                                <i class="fas fa-exchange-alt"></i>
                            </span>
                            <span class="text"><?= __('Change Status') ?></span>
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
<!-- Filter Modal -->
<!-- Filter Modal -->
<div class="modal fade" id="filterModal" tabindex="-1" role="dialog" aria-labelledby="filterModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><?= __('Filter Options') ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="filter-form">
                    <div class="row">
                        <?php if (!empty($searchFieldsArray)) : ?>
                            <?php $count = 0; ?>
                            <?php foreach ($searchFieldsArray as $field) : ?>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="<?= h($field['name']) ?>"><?= __($field['label']) ?></label>
                                        <?php if ($field['type'] === 'text') : ?>
                                            <input type="text" class="form-control" id="<?= h($field['name']) ?>" name="<?= h($field['name']) ?>">
                                        <?php elseif ($field['type'] === 'date') : ?>
                                            <input type="date" class="form-control" id="<?= h($field['name']) ?>" name="<?= h($field['name']) ?>">
                                        <?php elseif ($field['type'] === 'number') : ?>
                                            <input type="number" class="form-control" id="<?= h($field['name']) ?>" name="<?= h($field['name']) ?>">
                                        <?php elseif ($field['type'] === 'select') : ?>
                                            <select class="form-control" id="<?= h($field['name']) ?>" name="<?= h($field['name']) ?>">
                                                <?php foreach ($field['options'] as $value => $label) : ?>
                                                    <option value="<?= h($value) ?>"><?= h($label) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php $count++; ?>
                                <?php if ($count % 2 === 0) : ?>
                    </div>
                    <div class="row">
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="d-flex justify-content-evenly">
                    <p class="m-4"><?= __('No filters available.') ?></p>
                </div>
            <?php endif; ?>
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal"><?= __('Close') ?></button>
                <button type="button" class="btn btn-primary" id="apply-filter"><?= __('Apply Filter') ?></button>
            </div>
        </div>
    </div>
</div>

<?php
echo $this->element('data-table-script', [
    'columns' => $columns,
    'enitityName' => strToLower($entityName),
]);
?>

<script>
    $(document).ready(function() {
        let entityName = '<?= $entityName ?>';

        $('#change-status').on('click', function() {
            if (entityName !== 'order') return;

            var selectedOrders = $('.select-checkbox:checked').map(function() {
                var rowData = dataTable.row($(this).closest('tr')).data();
                return rowData ? {
                    id: rowData.id
                } : null;
            }).get();

            if (selectedOrders.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Order Selected',
                    text: 'Please select at least one order to change the status.',
                });
                return;
            }

            // Ensure PHP array is converted to JSON correctly
            var statuses = <?= json_encode($orderStatuses, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>;

            if (!statuses || statuses.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'No statuses available. Please check system settings.',
                });
                return;
            }

            var statusOptions = statuses.map(status =>
                `<option value="${status.id}">${status.name}</option>`
            ).join('');

            Swal.fire({
                title: 'Change Order Status',
                html: `<select id="order-status-select" class="swal2-input">${statusOptions}</select>`,
                showCancelButton: true,
                confirmButtonText: 'Apply',
                cancelButtonText: 'Cancel',
                preConfirm: () => {
                    return document.getElementById('order-status-select')?.value;
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    var newStatusId = result.value;

                    $.ajax({
                        type: 'POST',
                        url: '<?= $this->Url->build(['action' => 'changeStatus']) ?>',
                        data: {
                            selectedOrders: selectedOrders,
                            statusId: newStatusId
                        },
                        headers: {
                            'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                        },
                        success: function() {
                            Swal.fire({
                                icon: 'success',
                                title: 'Status Updated',
                                text: 'The order status has been successfully updated.',
                            }).then(() => location.reload());
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            console.error(errorThrown);
                            Swal.fire({
                                title: 'Error',
                                text: 'An error occurred while updating the status.',
                                icon: 'error',
                            });
                        }
                    });
                }
            });
        });
    });
</script>