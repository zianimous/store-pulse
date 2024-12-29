<?php 
function translateColumns($columns) {
    $translateColumns = [];
    foreach ($columns as $column) {
        $translation = str_replace('_id', '', $column);
        $translateColumns[$column] = __(ucfirst($translation));
    }
    return json_encode($translateColumns);
}
?>
<script>
$(document).ready(function () {
    var columns = <?= json_encode($columns) ?>;
    var translations = <?= (translateColumns($columns)) ?>;
    var entityName = '<?= strtolower($enitityName) ?>';
    var dataTable = new DataTable('#<?= strtolower($enitityName) ?>-data-table', {
        async:true,
        ajax: '<?= $this->Url->build(['action' => 'ajaxData']) ?>',
        columns: columns.map(function(column) {
            if (column == "id") {
                return { data: null,
                    orderable: false,
                    searchable: false,
                    render: function(data, type, row) {
                        return '<input type="checkbox" class="select-checkbox" value="' + data.id + '">';
                    } };
            } else if (column !== "actions") {
                return {data: column, title: translations[column]};
            }else {
                return {data: null, title: translations[column]};
            }
        }),
        createdRow: function(row, data, dataIndex) {
            <?php foreach ($associatedDatas as $associatedDataName => $associatedData) :?>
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

            if (entityName === 'product' && quantityColumnIndex !== -1) {
                var quantityValue = data['quantity'];

                // Check if quantity is 0, then change background color to red
                if (quantityValue === 0) {
                    $('td:eq(' + quantityColumnIndex + ')', row).css({
                        'color': 'red',
                        'font-weight': 'bold'
                    });
                }else {
                    $('td:eq(' + quantityColumnIndex + ')', row).css({
                        'color': 'gray',
                        'font-weight': 'bold'
                    });
                }
            }
        }
    });

    // Toggle visibility of buttons based on selected rows
    $('#' + entityName + '-data-table').on('change', '.select-checkbox', function() {
        var selectedCheckboxes = $('.select-checkbox:checked');
        $('#delete-info').toggle(selectedCheckboxes.length > 0);

        if (entityName === 'product') {
            $('#print-ticket').toggle(selectedCheckboxes.length > 0);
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
            name: rowData.name, // Replace with actual column name for product name
            price: rowData.price // Replace with actual column name for unit price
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

    // Generate HTML for tickets with proper dimensions
    var ticketHtml = '<div style="width: 80mm; font-family: Arial, sans-serif; line-height: 1.5; margin: 0 auto;">';
    selectedProducts.forEach(function(product) {
        ticketHtml += `
        <div style="padding: 10px; margin-bottom: 10px; border-bottom: 1px dashed #000;">
            <p style="text-align: center; font-size: 16px; font-weight: bold;">${product.name}</p>
            <p style="text-align: center; font-size: 14px; font-weight: bold;">${product.price} DA</p>
        </div>`;
    });
    ticketHtml += '</div>';

    // Open a new window for printing
    var ticketWindow = window.open('', '_blank', 'width=320,height=600');
    ticketWindow.document.write(`
    <html>
        <head>
            <title>Ticket</title>
            <style>
                @media print {
                    body {
                        margin: 0;
                        padding: 0;
                        width: 80mm;
                    }
                    div {
                        width: 80mm;
                        margin: 0 auto;
                        page-break-after: always;
                        page-break-inside: avoid;
                    }
                }
            </style>
        </head>
        <body>${ticketHtml}</body>
    </html>
    `);
    ticketWindow.document.close();
    ticketWindow.focus();
    ticketWindow.print();
    ticketWindow.close();
});

});
</script>





