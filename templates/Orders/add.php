<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Add Order') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($order) ?>
        <div class="row">
            <div class="col-md-4">
                <?= $this->Form->control('customer_id', [
                    'label' => __('Customer'),
                    'options' => $customers,
                    'empty' => __('Select a customer'),
                    'class' => 'form-control bg-light border-0 small select-2',
                ]); ?>
            </div>
            <div class="col-md-4">
                <?= $this->Form->control('supplier_id', [
                    'label' => __('Supplier'),
                    'options' => $suppliers,
                    'empty' => __('Select a supplier'),
                    'class' => 'form-control bg-light border-0 small select-2',
                ]); ?>
            </div>
            <div class="col-md-4">
                <?= $this->Form->control('order_date', [
                    'label' => __('Order Date'),
                    'type' => 'date',
                    'class' => 'form-control bg-light border-0 small',
                ]); ?>
            </div>
        </div>
        <br>
        <div id="product-rows">
            <div class="row product-row">
                <div class="col-md-4">
                    <?= $this->Form->control('products[0][id]', [
                        'label' => __('Product'),
                        'class' => 'form-control bg-light border-0 small select-2 product-select',
                        'options' => $products,
                        'empty' => __('Select a product'),
                    ]); ?>
                </div>
                <div class="col-md-3">
                    <?= $this->Form->control('products[0][quantity]', [
                        'label' => __('Quantity'),
                        'type' => 'number',
                        'class' => 'form-control bg-light border-0 small quantity-input',
                        'min' => 1,
                    ]); ?>
                </div>
                <div class="col-md-3">
                    <?= $this->Form->control('products[0][price]', [
                        'label' => __('Price'),
                        'type' => 'text',
                        'class' => 'form-control bg-light border-0 small price-input',
                        'readonly' => true,
                    ]); ?>
                </div>
                <div class="col-md-2">
                    <button type="button" class="btn btn-danger btn-icon-split remove-row">
                        <span class="icon text-white-50">
                            <i class="fas fa-minus"></i>
                        </span>
                    </button>
                </div>
            </div>
        </div>
        <br>
        <button type="button" id="add-product-row" class="btn btn-primary btn-icon-split">
            <span class="icon text-white-50">
                <i class="fas fa-plus"></i>
            </span>
            <span class="text"><?= __('Add Product') ?></span>
        </button>
        <br><br>
        <div id="totals-section">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th><?= __('Total Quantity') ?></th>
                        <th><?= __('Total HT') ?></th>
                        <th><?= __('Total TVA') ?></th>
                        <th><?= __('Total TTC') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td id="total-quantity">0</td>
                        <td id="total-ht">0.00</td>
                        <td id="total-tva">0.00</td>
                        <td id="total-ttc">0.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <br>
        <div class="row">
            <div class="col-sm-12">
                <button id="submit-order" type="submit" class="btn btn-success btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-check"></i>
                    </span>
                    <span class="text"><?= __('Submit') ?></span>
                </button>
                <a id="cancel-order" href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-danger btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-times"></i>
                    </span>
                    <span class="text"><?= __('Cancel') ?></span>
                </a>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function() {
        let rowCount = 1;

        // Initialize Select2 for existing elements
        $('.select-2').select2();

        // Add a new product row
        $('#add-product-row').on('click', function() {
            const newRow = `
                <div class="row product-row">
                    <div class="col-md-4">
                        <select name="products[${rowCount}][id]" class="form-control bg-light border-0 small select-2 product-select">
                            <option value=""><?= __('Select a product') ?></option>
                            <?php foreach ($products as $key => $value): ?>
                                <option value="<?= $key ?>"><?= $value ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <input type="number" name="products[${rowCount}][quantity]" min="1" class="form-control bg-light border-0 small quantity-input" />
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="products[${rowCount}][price]" readonly class="form-control bg-light border-0 small price-input" />
                    </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-danger btn-icon-split remove-row">
                            <span class="icon text-white-50">
                                <i class="fas fa-minus"></i>
                            </span>
                        </button>
                    </div>
                </div>`;
            $('#product-rows').append(newRow);

            // Re-initialize Select2 for the newly added select element
            $(`#product-rows .product-row:last .select-2`).select2();

            rowCount++;
        });

        // Remove a product row
        $(document).on('click', '.remove-row', function() {
            $(this).closest('.product-row').remove();
            calculateTotals();
        });

        // Fetch product price via AJAX
        $(document).on('change', '.product-select', function() {
            const row = $(this).closest('.product-row');
            const productId = $(this).val();

            if (productId) {
                $.ajax({
                    type: 'POST',
                    url: "<?php echo $this->Url->build(['controller' => 'Products', 'action' => 'getProductPrice']); ?>",
                    data: {
                        productId
                    },
                    headers: {
                        'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                    },
                    success: function(response) {
                        if (response.response.status == 'success' && response.response.price) {
                            row.find('.price-input').val(response.response.price); // Update the price input field
                            calculateTotals(); // Recalculate the totals
                        } else {
                            alert('Failed to fetch product price.'); // Handle error if price is not found
                        }
                    },
                    error: function() {
                        alert('Failed to fetch product price.');
                    }
                });
            } else {
                row.find('.price-input').val(''); // Clear the price field if no product selected
                calculateTotals(); // Recalculate totals in case of removal
            }
        });



        // Calculate totals
        const calculateTotals = () => {
            let totalQuantity = 0;
            let totalHT = 0;
            let totalTVA = 0;
            let totalTTC = 0;

            $('.product-row').each(function() {
                const quantity = parseInt($(this).find('.quantity-input').val()) || 0;
                const price = parseFloat($(this).find('.price-input').val()) || 0;
                const ht = quantity * price;

                totalQuantity += quantity;
                totalHT += ht;
            });

            totalTVA = totalHT * 0.2; // Assuming 20% VAT
            totalTTC = totalHT + totalTVA;

            $('#total-quantity').text(totalQuantity);
            $('#total-ht').text(totalHT.toFixed(2));
            $('#total-tva').text(totalTVA.toFixed(2));
            $('#total-ttc').text(totalTTC.toFixed(2));
        };

        // Recalculate totals on quantity input change
        $(document).on('input', '.quantity-input', calculateTotals);
    });
</script>