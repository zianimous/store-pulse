<?php

use PhpParser\Node\Expr\Empty_;

function translateColumns($columns)
{
    $translateColumns = [];
    foreach ($columns as $column) {
        $translation = str_replace('_id', '', $column);
        $translateColumns[$column] = __(ucfirst($translation));
    }
    return json_encode($translateColumns);
}
?>
<script>
    $(document).ready(function() {
        var columns = <?= json_encode($columns) ?>;
        var translations = <?= (translateColumns($columns)) ?>;
        var entityName = '<?= strtolower($enitityName) ?>';
        var dataTable = new DataTable('#<?= strtolower($enitityName) ?>-data-table', {
            async: true,
            ajax: {
                "url": "<?= $this->Url->build(['action' => 'ajaxData']) ?>",
                "data": function(d) {
                    $('#filter-form').serializeArray().forEach(function(field) {
                        d[field.name] = field.value;
                    });
                }
            },
            columns: columns.map(function(column) {
                if (column == "id") {
                    return {
                        data: null,
                        orderable: false,
                        searchable: false,
                        render: function(data, type, row) {
                            return '<input type="checkbox" class="select-checkbox" value="' + data.id + '">';
                        }
                    };
                } else if (column !== "actions") {
                    return {
                        data: column,
                        title: translations[column],
                        searchable: true
                    };
                } else {
                    return {
                        data: null,
                        title: translations[column]
                    };
                }
            }),
            createdRow: function(row, data, dataIndex) {
                <?php foreach ($associatedDatas as $associatedDataName => $associatedData) : ?>
                    var associatedData = <?= json_encode($associatedData) ?>;
                    var foreignKeyIndex = columns.indexOf('<?= $associatedDataName ?>');
                    if (foreignKeyIndex !== -1) {
                        var foreignKeyId = data['<?= $associatedDataName ?>'];
                        var foreignKeyName = associatedData[foreignKeyId];
                        data[foreignKeyIndex] = foreignKeyName;
                        $('td:eq(' + foreignKeyIndex + ')', row).html(foreignKeyName);
                    }
                <?php endforeach ?>

                // Add Edit and Delete buttons as FontAwesome icons in a single "Actions" column
                var actionsColumnIndex = columns.indexOf('actions');

                var editIcon = '<a href="<?= $this->Url->build(['action' => 'edit']) ?>/' + data.id + '" class="btn btn-outline-info btn-sm"><i class="fas fa-edit"></i></a>';
                var viewIcon = '<a href="<?= $this->Url->build(['action' => 'view']) ?>/' + data.id + '" class="btn btn-outline-warning btn-sm"><i class="fas fa-eye"></i></a>';
                var deleteIcon = '<a href="<?= $this->Url->build(['action' => 'delete']) ?>/' + data.id + '" class="btn btn-outline-danger btn-sm" onclick="return confirm(\'Are you sure you want to delete?\')"><i class="fas fa-trash"></i></a>';

                // Combine icons into the "Actions" column
                var actionsColumnHtml = editIcon + ' ' + viewIcon + ' ' + deleteIcon;

                // Append the combined icons to the "Actions" column
                $('td:eq(' + actionsColumnIndex + ')', row).html(actionsColumnHtml);
                var entityName = '<?= strtolower($enitityName) ?>';
                var quantityColumnIndex = columns.indexOf('quantity');
                var categoryColumnIndex = columns.indexOf('category');

                if (entityName === 'product' && quantityColumnIndex !== -1) {
                    var quantityValue = data['quantity'];

                    // Check if quantity is 0, then change background color to red
                    if (quantityValue === 0) {
                        $('td:eq(' + quantityColumnIndex + ')', row).css({
                            'color': 'red',
                            'font-weight': 'bold'
                        });
                    } else {
                        $('td:eq(' + quantityColumnIndex + ')', row).css({
                            'color': 'gray',
                            'font-weight': 'bold'
                        });
                    }
                }
                if (entityName === 'product' && categoryColumnIndex !== -1) {

                }
            }
        });

        // Toggle visibility of buttons based on selected rows
        $('#' + entityName + '-data-table').on('change', '.select-checkbox', function() {
            var selectedCheckboxes = $('.select-checkbox:checked');
            $('#delete-info').toggle(selectedCheckboxes.length > 0);


            if (entityName === 'product') {
                $('#print-ticket').toggle(selectedCheckboxes.length > 0);
                $('#add-to-collection').toggle(selectedCheckboxes.length > 0);
            }
            if (entityName === 'order') {
                $('#change-status').toggle(selectedCheckboxes.length > 0);
            }
        });

        $('#<?= strtolower($enitityName) ?>-data-table').on('change', '#select-all', function() {
            $('.select-checkbox').prop('checked', $(this).prop('checked'));
        });
        $('#delete-info').hide();

        $('#<?= strtolower($enitityName) ?>-data-table').on('change', '.select-checkbox', function() {
            var anyCheckboxChecked = $('.select-checkbox:checked').length > 0;
            $('#delete-info').toggle(anyCheckboxChecked);
        });

        // Add click event for "Delete Selected" button
        $('#delete-info').on('click', function() {
            var selectedIds = $('.select-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            $.ajax({
                type: "post",
                url: "<?= $this->Url->build(['action' => 'ajaxDelete']) ?>",
                data: {
                    selectedIds: selectedIds
                },
                dataType: 'json',
                headers: {
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                },
                success: function(response) {
                    if (response.data.result) {
                        // Show success message with SweetAlert
                        Swal.fire({
                            icon: 'success',
                            title: '<?= __("Deletion Successful") ?>',
                            text: '<?= __("Deleted") ?> ' + response.data.count + ' <?= __("record(s)") ?>',
                        }).then(() => {
                            // Reload DataTable
                            $('#<?= strtolower($enitityName) ?>-data-table').DataTable().ajax.reload();
                        });
                    } else {
                        // Show error message with SweetAlert
                        Swal.fire({
                            icon: 'error',
                            title: '<?= __("Deletion Failed") ?>',
                            text: '<?= __("Failed to delete records") ?>',
                        });
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error(error);
                    Swal.fire({
                        title: 'Error',
                        text: 'An error occurred while processing your request',
                        icon: 'error',
                    });
                }
            });
        });

        // Print Ticket functionality for product table
        // Print Ticket functionality for product table
        $('#print-ticket').on('click', function() {
            if (entityName !== 'product') return;

            var selectedProducts = $('.select-checkbox:checked').map(function() {
                var rowData = dataTable.row($(this).closest('tr')).data();
                return {
                    id: rowData.id,
                    ean_13: rowData.ean_13,
                    name: rowData.name, // Replace with actual column name for product name
                    price: rowData.price // Replace with actual column name for price
                };
            }).get();

            if (selectedProducts.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Product Selected',
                    text: 'Please select at least one product to print.',
                });
                return;
            }

            // Send the selected products to the server
            $.ajax({
                type: 'POST',
                url: '<?= $this->Url->build(['action' => 'generateTicket']) ?>',
                data: {
                    selectedProducts: selectedProducts
                },
                headers: {
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                },
                success: function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'PDF Generated',
                        text: 'The PDF has been successfully generated and will open shortly.',
                    }).then(() => {
                        location.reload();
                    });
                },
                error: function(xhr, textStatus, errorThrown) {
                    console.error(errorThrown);
                    Swal.fire({
                        title: 'Error',
                        text: 'An error occurred while generating the PDF.',
                        icon: 'error',
                    });
                }
            });
        });
        $('#add-to-collection').on('click', function() {
            if (entityName !== 'product') return;

            var selectedProducts = $('.select-checkbox:checked').map(function() {
                var rowData = dataTable.row($(this).closest('tr')).data();
                return {
                    id: rowData.id,
                    name: rowData.name,
                };
            }).get();

            if (selectedProducts.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: 'No Product Selected',
                    text: 'Please select at least one product to add to the collection.',
                });
                return;
            }

            // Fetch collections list from server
            $.ajax({
                type: 'GET',
                url: '<?= $this->Url->build(['controller' => 'Collections', 'action' => 'getCollectionsAjax']) ?>',
                success: function(response) {
                    if (!response || !response.data || typeof response.data !== 'object') {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: 'Failed to load collections.',
                        });
                        return;
                    }

                    // Build select options from response.data object (id => title)
                    const optionsHtml = Object.entries(response.data).map(function([id, title]) {
                        return `<option value="${id}">${title}</option>`;
                    }).join('');

                    // Show modal with dropdown
                    // Show modal with multi-select dropdown
                    // Build table rows with checkboxes
const tableRowsHtml = Object.entries(response.data).map(([id, title]) => {
    return `
        <tr>
            <td><input type="checkbox" class="collection-checkbox" value="${id}"></td>
            <td>${title}</td>
        </tr>
    `;
}).join('');

// Show modal with Bootstrap-styled table
Swal.fire({
    title: 'Select Collections',
    html: `
        <div class="table-responsive">
            <table class="table table-bordered table-sm">
                <thead>
                    <tr>
                        <th>Select</th>
                        <th>Collection Name</th>
                    </tr>
                </thead>
                <tbody>
                    ${tableRowsHtml}
                </tbody>
            </table>
        </div>
    `,
    showCancelButton: true,
    confirmButtonText: 'Submit',
    customClass: {
        htmlContainer: 'text-start'
    },
    preConfirm: () => {
        const selectedCollectionIds = [];
        $('.collection-checkbox:checked').each(function () {
            selectedCollectionIds.push($(this).val());
        });

        if (selectedCollectionIds.length === 0) {
            Swal.showValidationMessage('Please select at least one collection');
            return false;
        }
        return selectedCollectionIds;
    }
}).then((result) => {
    if (result.isConfirmed) {
        const selectedCollectionIds = result.value;

        // Send selected products + selected collections
        $.ajax({
            type: 'POST',
            url: '<?= $this->Url->build(['controller' => 'CollectionProducts', 'action' => 'addToCollection']) ?>',
            data: {
                selectedProducts: JSON.stringify(selectedProducts),
                collectionIds: JSON.stringify(selectedCollectionIds)
            },
            traditional: true,
            headers: {
                'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
            },
            success: function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Success',
                    text: 'Products successfully added to the selected collections.',
                }).then(() => {
                    location.reload();
                });
            },
            error: function (xhr, textStatus, errorThrown) {
                console.error(errorThrown);
                Swal.fire({
                    title: 'Error',
                    text: 'An error occurred while adding products to the collections.',
                    icon: 'error',
                });
            }
        });
    }
});

                }
            });
        });


        $('#change-status').on('click', function() {
            if (entityName !== 'order') return;

            var selectedOrders = $('.select-checkbox:checked').map(function() {
                return $(this).val();
            }).get();

            if (selectedOrders.length === 0) {
                Swal.fire({
                    icon: 'info',
                    title: '<?= __("No Order Selected") ?>',
                    text: '<?= __("Please select at least one order to change the status.") ?>',
                });
                return;
            }

            // Ensure PHP array is converted to JSON correctly
            var statuses = <?= isset($orderStatuses) && !empty($orderStatuses) ? json_encode($orderStatuses) :  json_encode([]) ?>;

            if (!statuses || statuses.length === 0) {
                Swal.fire({
                    icon: 'error',
                    title: '<?= __("Error") ?>',
                    text: '<?= __("No statuses available. Please check system settings.") ?>',
                });
                return;
            }

            var statusesArray = Object.keys(statuses).map(key => ({
                id: key,
                name: statuses[key]
            }));

            var statusOptions = statusesArray.map(status =>
                `<option value="${status.id}">${status.name}</option>`
            ).join('');

            Swal.fire({
                title: '<?= __("Change Order Status") ?>',
                html: `<select id="order-status-select" class="swal2-input">${statusOptions}</select>`,
                showCancelButton: true,
                confirmButtonText: '<?= __("Apply") ?>',
                cancelButtonText: '<?= __("Cancel") ?>',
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
                                title: '<?= __("Status Updated") ?>',
                                text: '<?= __("The order status has been successfully updated.") ?>',
                            }).then(() => location.reload());
                        },
                        error: function(xhr, textStatus, errorThrown) {
                            console.error(errorThrown);
                            Swal.fire({
                                title: '<?= __("Error") ?>',
                                text: '<?= __("An error occurred while updating the status.") ?>',
                                icon: 'error',
                            });
                        }
                    });
                }
            });
        });
        $('#apply-filter').on('click', function() {
            dataTable.ajax.reload();

            // Close the modal properly
            $('#filterModal').modal('hide');
        });

    });
</script>