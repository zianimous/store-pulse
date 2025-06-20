<div class="container-fluid">
    <div class="row">
        <!-- Categories and Brands Card -->
        <div class="col-md-3">
            <div class="card h-100 d-flex flex-column">
                <div class="card-header">
                    <?php echo __('Categories & Brands'); ?>
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="row">
                        <div class="col-md-12"><?= $this->Form->control('category_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $categories, 'empty' => true, 'id' => 'category-id']); ?></div>
                    </div>
                    <div class="row">
                        <div class="col-md-12"><?= $this->Form->control('brand_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $brands, 'empty' => true, 'id' => 'brand-id']); ?></div>
                    </div>

                    <!-- Product Models Squares -->
                    <div class="row mt-3 flex-grow-1">
                        <?php foreach ($products as $product) : ?>
                            <div class="col-md-6 mb-3 product-card" data-product-name="<?= $product->name; ?>" data-product-id="<?= $product->id; ?>" data-product-price="<?= $product->price; ?>">
                                <div class="bg-light border rounded p-3 h-100">
                                    <strong><?= h($product->name); ?></strong><br>
                                    <?php if (!empty($product->picture)):?>
                                        <img src="<?= $this->Url->build('/img/products/' . $product->picture) ?>" width="80">
                                    <?php endif; ?>
                                    <p>
                                        <small><?= __('Quantity') ?> : </small>
                                        <?php $textClass = ($product->quantity > 0) ? "success" : "danger" ?>
                                        <small class="text-<?= $textClass ?>"><strong><?php echo h($product->quantity); ?></strong></small>
                                    </p>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products List Card -->
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">
                    <div class="row">
                        <div class="col-md-3"><?php echo __('Products'); ?></div>
                        <div class="col-md-9"><?= $this->Form->control('product_id', [
                                                    'label' => false,
                                                    'class' => 'form-control bg-light border-0 small select-2',
                                                    'options' => $productsList,
                                                    'empty' => __('Search by product'),
                                                    'id' => 'product-id'
                                                ]); ?>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th><?= __('Name') ?></th>
                                <th><?= __('Quantity') ?></th>
                                <th><?= __('Price') ?></th>
                                <th><?= __('Subtotal') ?></th>
                                <th><?= __('Action') ?></th>
                            </tr>
                        </thead>
                        <tbody class="products-selected">
                            <!-- Selected products will be displayed here dynamically -->
                        </tbody>
                        
                    </table>
                        <div class="row pl-2 mt-1">
                            <button id="another-product" class="btn btn-info">+ <?=__('Another') ?></button>
                        </div>
                </div>
            </div>
        </div>

        <!-- Processing Sales Card -->
        <!-- Processing Sales Card -->
        <!-- Processing Sales Card -->
        <div class="col-md-3">
            <div class="card h-100">
                <div class="card-header">
                    <?php echo __('Processing Sales'); ?>
                </div>
                <div class="card-body">
                    <!-- Display information about processing sales here -->
                    <div class="col-md-12 d-flex justify-content-around">
                        <?= $this->Form->control('customer_id', [
                            'label' => false,
                            'class' => 'form-control w-full bg-light border-0 small select-2',
                            'options' => $customers,
                            'empty' => __('Select a customer'),
                            'id' => 'customer-id'
                        ]); ?>
                    </div><br>

                    <p><strong><?= __('Total Quantity') ?>:</strong> <span id="processing-total-quantity">0</span></p>
                    <p><strong><?= __('Total Price') ?>:</strong> <span id="processing-total-price">0.00</span></p>
                    <p><strong><?= __('Total Price After Discount') ?>:</strong> <span id="processing-total-price-after-discount">0.00</span></p>

                    <!-- Payment Section -->
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="discount"><?= __('Discount') ?>:</label>
                            <input type="number" id="discount" class="form-control" min="0" step="0.01">
                        </div>  

                        <div class="form-group col-md-6">
                            <label for="amount-paid"><?= __('Amount Paid') ?>:</label>
                            <input type="number" id="amount-paid" class="form-control" min="0" step="0.01">
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="remaining-balance"><?= __('Remaining Balance') ?>:</label>
                            <input type="text" name="remaining" id="remaining-balance" class="form-control" readonly>
                        </div>

                        <div class="form-group col-md-6">
                            <label for="cash-back"><?= __('Cash Back') ?>:</label>
                            <input type="text" id="cash-back" class="form-control" readonly>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-sm-8">
                            <button class="btn btn-success" id="complete-sale-btn"><?php echo __('Complete Sale'); ?></button>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="print-receipt-checkbox">
                                <label class="form-check-label" for="print-receipt-checkbox"><?= __('Print Receipt') ?></label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <script>
            document.getElementById('amount-paid').addEventListener('input', function() {
                let totalPrice = parseFloat(document.getElementById('processing-total-price-after-discount').textContent) || parseFloat(document.getElementById('processing-total-price').textContent) || 0;
                
                let amountPaid = parseFloat(this.value) || 0;

                let remainingBalance = totalPrice - amountPaid;
                let cashBack = amountPaid > totalPrice ? amountPaid - totalPrice : 0;

                document.getElementById('remaining-balance').value = remainingBalance > 0 ? remainingBalance.toFixed(2) : "0.00";
                document.getElementById('cash-back').value = cashBack > 0 ? cashBack.toFixed(2) : "0.00";
            });
        </script>

    </div>
</div>

<script>
    $(document).ready(function() {
        const selectedProducts = new Map();
        let customerId = null;
        let remaining = 0;
        let discount = 0;
        let discountCalculationMethod = parseInt(<?= $settings['discount_calculation_method']?>);
        let totalWithDiscount = 0;
        
        $('#customer-id').on('select2:select', function(e) {
            customerId = $(this).val();
        });
        
        $('#amount-paid').on('focusout', function(e) {
            $('#discount').triggerHandler('focusout');
            remaining = parseFloat($("#remaining-balance").val());
            if (isNaN(remaining)) {
                remaining = 0;
            }
        });
        
        $('#another-product').on('click', function(e) {
            const productId = Date.now();
            const defaultPrice = 0;
            
            // Add to selectedProducts map
            selectedProducts.set(productId, {
                name: 'PR' + productId,
                price: defaultPrice,
                quantity: 1
            });
            
            updateSelectedProductsTable();
        });

        // Global functions to handle quantity and price updates
        window.updateQuantity = function(productId, amount) {
            if (selectedProducts.has(productId)) {
                const currentQuantity = selectedProducts.get(productId).quantity;
                const newQuantity = Math.max(currentQuantity + amount, 1);
                selectedProducts.set(productId, {
                    ...selectedProducts.get(productId),
                    quantity: newQuantity
                });
                updateSelectedProductsTable();
            }
        };

        window.updatePrice = function(productId, newPrice) {
            if (selectedProducts.has(productId)) {
                selectedProducts.set(productId, {
                    ...selectedProducts.get(productId),
                    price: parseFloat(newPrice) || 0
                });
                updateSelectedProductsTable();
            }
        };

        window.deleteRow = function(productId) {
            selectedProducts.delete(productId);
            updateSelectedProductsTable();
        };


        function updateSelectedProductsTable() {
            $('.products-selected').empty();

            let totalQuantity = 0;
            let totalPrice = 0;

            selectedProducts.forEach(function(product, productId) {
                const subtotal = product.price * product.quantity;
                totalQuantity += product.quantity;
                totalPrice += subtotal;

                const rowHtml = `<tr data-product-id="${productId}">
                            <td>${product.name}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="updateQuantity(${productId}, -1)">-</button>
                                <span class="quantity" data-product-id="${productId}">${product.quantity}</span>
                                <button class="btn btn-sm btn-outline-success" onclick="updateQuantity(${productId}, 1)">+</button>
                            </td>
                            <td width="25%">
                                <input type="number" class="form-control price-input" value="${product.price}" step="0.01" data-product-id="${productId}" onfocusout="updatePrice(${productId}, this.value)" onchange="updatePrice(${productId}, this.value)">
                            </td>
                            <td class="subtotal-cell">${subtotal.toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteRow(${productId})">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                $('.products-selected').append(rowHtml);
            });

            // Update the total quantity and total price in the Processing Sales card
            $('#processing-total-quantity').text(totalQuantity);
            $('#processing-total-price').text(totalPrice.toFixed(2));
            $('#discount').triggerHandler('focusout');
        }



        window.updateQuantity = function(productId, amount) {
            if (selectedProducts.has(productId)) {
                const currentQuantity = selectedProducts.get(productId).quantity;
                const newQuantity = Math.max(currentQuantity + amount, 1);
                selectedProducts.set(productId, {
                    ...selectedProducts.get(productId),
                    quantity: newQuantity
                });
                updateSelectedProductsTable();
            }
        };

        window.updatePrice = function(productId, newPrice) {
            if (selectedProducts.has(productId)) {
                selectedProducts.set(productId, {
                    ...selectedProducts.get(productId),
                    price: parseFloat(newPrice)
                });
                updateSelectedProductsTable();
            }
        };

        window.deleteRow = function(productId) {
            selectedProducts.delete(productId);
            updateSelectedProductsTable();
        };


        $('.flex-grow-1').on('click', '.product-card', function() {
            const productId = $(this).data('product-id');
            const productName = $(this).data('product-name');
            const productPrice = parseFloat($(this).data('product-price'));

            if (selectedProducts.has(productId)) {
                const currentQuantity = selectedProducts.get(productId).quantity;
                selectedProducts.set(productId, {
                    name: productName,
                    price: productPrice,
                    quantity: currentQuantity + 1
                });
            } else {
                selectedProducts.set(productId, {
                    name: productName,
                    price: productPrice,
                    quantity: 1
                });
            }

            updateSelectedProductsTable();
        });

        function updateSelectedProductsTable() {
            $('.products-selected').empty();

            let totalQuantity = 0;
            let totalPrice = 0;

            selectedProducts.forEach(function(product, productId) {
                const subtotal = product.price * product.quantity;
                totalQuantity += product.quantity;
                totalPrice += subtotal;

                const rowHtml = `<tr>
                            <td>${product.name}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="updateQuantity(${productId}, -1)">-</button>
                                <span class="quantity" data-product-id="${productId}">${product.quantity}</span>
                                <button class="btn btn-sm btn-outline-success" onclick="updateQuantity(${productId}, 1)">+</button>
                            </td>
                            <td width="25%">
                                <input type="number" class="form-control" value="${product.price}" step="10" data-product-id="${productId}" onfocusout="updatePrice(${productId}, this.value)" onchange="updatePrice(${productId}, this.value)">
                            </td>
                            <td>${subtotal.toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteRow(${productId})">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </td>
                        </tr>`;
                $('.products-selected').append(rowHtml);
            });

            // Update the total quantity and total price in the Processing Sales card
            $('#processing-total-quantity').text(totalQuantity);
            $('#processing-total-price').text(totalPrice.toFixed(2));
        }
        $('#complete-sale-btn').on('click', function() {
            let printReceipt = $('#print-receipt-checkbox').is(':checked');
            if (selectedProducts.size == 0) {
                Swal.fire({
                    icon: 'warning',
                    title: '<?= __("No Products Selected") ?>',
                    text: '<?= __("You must choose at least one product") ?>',
                    confirmButtonText: 'OK'
                });
                return;
            } else {
                const selectedProductsArray = Array.from(selectedProducts.entries()).map(([productId, productData]) => ({
                    productId: productId,
                    quantity: productData.quantity,
                    price: productData.price
                }));

                Swal.fire({
                    icon: 'success',
                    showCloseButton: true,
                    showCancelButton: true,
                    showConfirmButton: true,
                    confirmButtonText: 'confirm',
                    title: '<?= __("Confirm") ?>',
                }).then(() => {
                    $.ajax({
                        type: "POST",
                        url: "<?php echo $this->Url->build(['controller' => 'Pos', 'action' => 'processSaleAjax']); ?>",
                        data: {
                            selectedProducts: selectedProductsArray,
                            customerId: customerId,
                            remaining: remaining,
                            discount: discount
                        },
                        headers: {
                            'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                        },
                        dataType: "json",
                        success: function(response) {
                            if (response.data.passed) {
                                if (printReceipt) {
                                    window.open(response.data.receiptUrl, '_blank');
                                }
                                Swal.fire({
                                    icon: 'success',
                                    title: '<?= __("Succeeded") ?>',
                                    text: '<?= __("Sale Number : ") ?>' + response.data.orderId + ' <?= __("Succeeded") ?>',
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: '<?= __("Failed") ?>',
                                    text: '<?= __("Failed to process sales") ?>',
                                });
                            }
                        },
                        error: function(error) {
                            console.error(error);
                        }
                    });
                });
            }
        });

        $('#category-id').on('change', function() {
            const categoryId = $(this).val();
            updateProductList(categoryId, $('#brand-id').val());
        });

        // Event listener for brand selection
        $('#brand-id').on('change', function() {
            const brandId = $(this).val();
            updateProductList($('#category-id').val(), brandId);
        });

        $('#product-id').on('change', function() {
            const productId = $(this).val();
            updateProductList(null, null, productId);
        });

        // Function to update the product list based on category and brand
        function updateProductList(categoryId, brandId, productId) {
            // Use AJAX to fetch filtered products from the server
            $.ajax({
                type: "POST",
                url: "<?php echo $this->Url->build(['controller' => 'Products', 'action' => 'getFilteredProductsAjax']); ?>",
                data: {
                    categoryId: categoryId,
                    brandId: brandId,
                    productId: productId,
                },
                headers: {
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                },
                dataType: "json",
                success: function(response) {
                    if (response.data.passed) {
                        displayProducts(response.data.products);
                    } else {
                        console.error("Failed to fetch filtered products");
                    }
                },
                error: function(error) {
                    console.error(error);
                }
            });
        }

        // Function to display products in the product list
        function displayProducts(products) {
            // Clear existing product cards
            $('.product-card').remove();

            // Add new product cards based on the filtered products
            products.forEach(function(product) {
                let textClass = product.quantity > 0 ? "success" : "danger";
                const productCard = `
                    <div class="col-md-6 mb-3 product-card" data-product-name="${product.name}" data-product-id="${product.id}" data-product-price="${product.price}">
                        <div class="bg-light border rounded p-3 h-100">
                            <strong>${product.name}</strong><br>
                            ${product.picture ? `<img src="/store-pulse/img/products/${product.picture}" width="80" class="img-fluid mb-2" alt="${product.name}">` : ''}
                            <p>
                                <small>Quantity: </small>
                                <small class="text-${product.quantity > 0 ? 'success' : 'danger'}"><strong>${product.quantity}</strong></small>
                            </p>
                        </div>
                    </div>`;
                $('.flex-grow-1').append(productCard);

            });
        }
    });
</script>

<script>
    $(document).ready(function() {
        // Add click and hover events for product cards
        $('.flex-grow-1').on('click', '.product-card', function() {
            $('.product-card').removeClass('clicked');
            $(this).addClass('clicked');
        });

        $('.product-card').hover(
            function() {
                $(this).addClass('hover');
            },
            function() {
                $(this).removeClass('hover');
            });

        // Add click event for product list items
        $('#complete-sale-btn').on('click', function() {
            const selectedProductIdsArray = Array.from(selectedProducts.keys());

            // Now you have an array of selected product IDs
            // You can use this array for further processing.
        });
    });
</script>

<style>
    .product-card.hover {
        border: 2px solid #17a2b8;
    }

    .product-card.clicked {
        border: 2px solid #28a745;
    }
</style>