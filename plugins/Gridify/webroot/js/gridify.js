class Gridify {
    constructor(selector, config) {
        this.table = $(selector);
        this.columns = config.columns;
        this.ajaxUrl = config.ajaxUrl;
        this.entityName = config.entityName;
        this.associatedDatas = config.associatedDatas || {};
        this.csrfToken = config.csrfToken;
        this.init();
    }

    init() {
        const self = this;

        this.dataTable = this.table.DataTable({
            responsive: true,
            autoWidth: false,
            ajax: {
                url: self.ajaxUrl,
                data: function(d) {
                    $('#filter-form').serializeArray().forEach(f => d[f.name] = f.value);
                }
            },
            columns: self.columns.map(col => {
                if (col === 'id') {
                    return { 
                        data: null, 
                        orderable: false, 
                        render: d => `<input type="checkbox" class="select-checkbox" value="${d.id}">` 
                    };
                } else if (col === 'actions') {
                    return { 
                        data: null, 
                        render: d => self.renderActions(d) 
                    };
                } else {
                    return { 
                        data: col, 
                        title: self.formatColumnName(col), 
                        searchable: true 
                    };
                }
            }),
            createdRow: function(row, data) {
                self.formatRow(row, data);
            },
            rowCallback: function(row, data) {
                $(row).hover(
                    () => $(row).addClass('table-active'),
                    () => $(row).removeClass('table-active')
                );
            }
        });

        this.initRowSelection();
    }

    formatColumnName(col) {
        return col.replace('_', ' ').replace(/\b\w/g, c => c.toUpperCase());
    }

    renderActions(data) {
        return `
            <div class="d-flex gap-2">
                <a href="${this.entityName}/edit/${data.id}" class="btn btn-sm btn-primary" data-bs-toggle="tooltip" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>
                <a href="${this.entityName}/view/${data.id}" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="View">
                    <i class="fas fa-eye"></i>
                </a>
                <a href="${this.entityName}/delete/${data.id}" class="btn btn-sm btn-danger delete-btn" data-bs-toggle="tooltip" title="Delete">
                    <i class="fas fa-trash"></i>
                </a>
            </div>
        `;
    }

    formatRow(row, data) {
        Object.keys(this.associatedDatas).forEach(fk => {
            let index = this.columns.indexOf(fk);
            if(index !== -1) {
                $('td:eq('+index+')', row).html(this.associatedDatas[fk][data[fk]]);
            }
        });
    }

    initRowSelection() {
        const self = this;

        // Toggle row selection highlight
        this.table.on('change', '.select-checkbox', function() {
            $(this).closest('tr').toggleClass('table-primary', $(this).prop('checked'));
            self.toggleBulkActions();
        });

        // Select all toggle
        this.table.on('change', '#select-all', function() {
            const checked = $(this).prop('checked');
            $('.select-checkbox').prop('checked', checked).trigger('change');
        });

        // Delete single row
        this.table.on('click', '.delete-btn', function(e) {
            e.preventDefault();
            const url = $(this).attr('href');
            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone.",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete it!',
            }).then(result => {
                if (result.isConfirmed) {
                    $.post(url, {_csrfToken: self.csrfToken}, function() {
                        Swal.fire('Deleted!', 'Record has been deleted.', 'success');
                        self.dataTable.ajax.reload();
                    });
                }
            });
        });
    }

    toggleBulkActions() {
        const selected = $('.select-checkbox:checked').length;
        $('#delete-info').toggle(selected > 0);
    }
}
