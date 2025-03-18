<?php

/**
 * @var \App\View\AppView $this
 */
$actionId = $this->request->getParam('pass.0');
?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Add Order') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($order) ?>
        <div class="row">
            <?php if ($actionId == "2") : ?>
                <div class="col-md-4">
                    <?= $this->Form->control('customer_id', [
                        'label' => __('Customer'),
                        'options' => $customers,
                        'empty' => __('Select a customer'),
                        'class' => 'form-control bg-light border-0 small select-2',
                    ]); ?>
                </div>
            <?php endif ?>
            <?php if ($actionId == '1') : ?>
                <div class="col-md-4">
                    <?= $this->Form->control('supplier_id', [
                        'label' => __('Supplier'),
                        'options' => $suppliers,
                        'empty' => __('Select a supplier'),
                        'class' => 'form-control bg-light border-0 small select-2',
                    ]); ?>
                </div>
            <?php endif ?>
            <div class="col-md-4">
                <?= $this->Form->control('order_date', [
                    'label' => __('Date'),
                    'type' => 'date',
                    'default' => date('m-d-y'),
                    'class' => 'form-control bg-light border-0 small',
                ]); ?>
            </div>
            <div class="col-md-4">
                <?= $this->Form->control('tax_id', [
                    'label' => __('Tax'),
                    'class' => 'form-control bg-light border-0 small',
                ]); ?>
            </div>
        </div>
        <br>
        <div id="product-rows">

        </div>
        <br>
        <div class="row">
            <div class="col-sm-4">
                <button type="button" id="add-product-row" class="btn btn-primary btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-plus"></i>
                    </span>
                    <span class="text"><?= __('Add Product') ?></span>
                </button>
            </div>
            <div class="col-sm-8">
                <div class="row">
                    <div class="col-sm-4">
                        <?= $this->Form->control('total_discount', [
                            'label' => __('Discount'),
                            'required' => false,
                            'class' => 'form-control bg-light border-0 small',
                        ]); ?>
                    </div>
                    <div class="col-sm-4">
                        <?= $this->Form->control('amount_paid', [
                            'class' => 'form-control bg-light border-0 small',
                        ]); ?>
                    </div>
                    <div class="col-sm-4">
                        <?= $this->Form->control('remaining', [
                            'class' => 'form-control bg-light border-0 small',
                            'disabled' => true
                        ]); ?>
                    </div>
                </div>
            </div>

        </div>

        <br><br>
        <div id="totals-section">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th><?= __('Total Quantity') ?></th>
                        <th><?= __('Total HT') ?></th>
                        <th><?= __('Total Discount') ?></th> <!-- Added Discount Column -->
                        <th><?= __('Total TVA') ?></th>
                        <th><?= __('Total TTC') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td id="total-quantity">0</td>
                        <td id="total-ht">0.00</td>
                        <td id="total-discount">0.00</td> <!-- Added Discount Value -->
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
                <a id="cancel-order" href="<?= $this->Url->build(['action' => 'index', $actionId]) ?>" class="btn btn-danger btn-icon-split">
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
                <div class="row product-row mt-2">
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
                        <button type="button" class="btn btn-danger btn-icon-split remove-row float-end">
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

        $('#submit-order').on('click', function(event) {
            if ($('#product-rows').children().length === 0) {
                // Use SweetAlert for a nicer alert box
                Swal.fire({
                    icon: 'warning', // Choose icon type (warning, error, info, success)
                    title: 'Oops...',
                    text: "<?= __('Please add at least one product.') ?>", // Translated message
                    confirmButtonText: 'OK', // Text for the confirmation button
                });
                event.preventDefault(); // Prevent form submission
            }
        });


        $('#tax-id').on('change', function() {
            calculateTotals();
        });
        $('#total-discount').on('focusout', function() {
            calculateTotals();
        });
        $('#amount-paid').on('focusout', function() {
            let amountPaid = parseFloat($('#amount-paid').val()) || 0;
            let totalTTC = parseFloat($('#total-ttc').text()) || 0;

            let remaining = totalTTC - amountPaid;
            $('#remaining').val(remaining.toFixed(2));

        });



        // Calculate totals
        const calculateTotals = () => {
            let totalQuantity = 0;
            let totalHT = 0;
            let totalTVA = 0; // Declare totalTVA here
            let totalTTC = 0;
            let taxRateText = $('#tax-id option:selected').text() || 0;
            let totalDiscount = parseFloat($('#total-discount').val()) || 0;
            let discountCalculationMethod = parseInt(<?= $settings['discount_calculation_method'] ?>);
            let taxRate = parseFloat(taxRateText) || 0;

            $('.product-row').each(function() {
                const quantity = parseInt($(this).find('.quantity-input').val()) || 0;
                const price = parseFloat($(this).find('.price-input').val()) || 0;
                const ht = quantity * price;

                totalQuantity += quantity;
                totalHT += ht;
            });
            console.log(totalHT);

            // Recalculate totalTVA (tax amount) based on the totalHT and taxRate
            if (discountCalculationMethod == 1) {
                totalDiscount = (totalDiscount * totalHT) / 100;
                totalHT = totalHT - totalDiscount;
            } else if (discountCalculationMethod == 2) {
                // Method 2: Discount by fixed value
                totalHT = totalHT - totalDiscount;
            }
            totalTVA = (totalHT * taxRate) / 100;
            // Recalculate totalTTC (total including VAT)
            totalTTC = totalHT + totalTVA;

            // Update the totals in the table
            $('#total-quantity').text(totalQuantity);
            $('#total-ht').text(totalHT.toFixed(2));
            $('#total-tva').text(totalTVA.toFixed(2));
            $('#total-ttc').text(totalTTC.toFixed(2));
            $('#total-discount').text(totalDiscount.toFixed(2));
        };


        // Recalculate totals on quantity input change
        $(document).on('input', '.quantity-input', calculateTotals);
    });
</script>