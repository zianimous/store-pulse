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
                            <div class="col-md-6 mb-3 product-card" data-product-id="<?= $product->id; ?>" data-product-price="<?= $product->price; ?>">
                                <div class="bg-light border rounded p-3 h-100">
                                    <?php echo h($product->name); ?>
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
                    <?php echo __('Products'); ?>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Subtotal</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="products-selected">
                            <!-- Selected products will be displayed here dynamically -->
                        </tbody>
                    </table>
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
                    <p><strong>Total Quantity:</strong> <span id="processing-total-quantity">0</span></p>
                    <p><strong>Total Price:</strong> <span id="processing-total-price">0.00</span></p>
                    <button class="btn btn-success" id="complete-sale-btn"><?php echo __('Complete Sale'); ?></button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        const selectedProducts = new Map();

        function updateSelectedProductsTable() {
            $('.products-selected').empty();

            selectedProducts.forEach(function(product, productId) {
                const subtotal = product.price * product.quantity;
                const rowHtml = `<tr>
                                    <td>${product.name}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger" onclick="updateQuantity('${productId}', -1)">-</button>
                                        <span class="quantity" data-product-id="${productId}">${product.quantity}</span>
                                        <button class="btn btn-sm btn-outline-success" onclick="updateQuantity('${productId}', 1)">+</button>
                                    </td>
                                    <td width="25%">
                                        <input type="number" class="form-control" value="${product.price}" step="0.01" data-product-id="${productId}" onchange="updatePrice('${productId}', this.value)">
                                    </td>
                                    <td>${subtotal.toFixed(2)}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteRow('${productId}')">
                                            <i class="fa fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>`;
                $('.products-selected').append(rowHtml);
            });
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
            const productName = $(this).text();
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
                                <button class="btn btn-sm btn-outline-danger" onclick="updateQuantity('${productId}', -1)">-</button>
                                <span class="quantity" data-product-id="${productId}">${product.quantity}</span>
                                <button class="btn btn-sm btn-outline-success" onclick="updateQuantity('${productId}', 1)">+</button>
                            </td>
                            <td width="25%">
                                <input type="number" class="form-control" value="${product.price}" step="0.01" data-product-id="${productId}" onchange="updatePrice('${productId}', this.value)">
                            </td>
                            <td>${subtotal.toFixed(2)}</td>
                            <td>
                                <button class="btn btn-sm btn-outline-danger" onclick="deleteRow('${productId}')">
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
            const selectedProductsArray = Array.from(selectedProducts.entries()).map(([productId, productData]) => ({
                productId: productId,
                quantity: productData.quantity,
                price: productData.price
            }));
            $.ajax({
                type: "POST",
                url: "<?php echo $this->Url->build(['controller' => 'Pos', 'action' => 'processSaleAjax']); ?>",
                data: { selectedProducts: selectedProductsArray },
                headers: {
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                },
                dataType: "json",  // Assuming the response will be in JSON format
                success: function(response) {
                    if (response.data.passed) {
                        Swal.fire({
                            icon: 'success',
                            title: '<?= __("Succeded") ?>',
                            text: '<?= __("Sale Number : ") ?>' + response.data.orderId + ' <?= __("Succeded") ?>',
                        }).then(() => {
                            location.reload();
                        });
                    }else {
                        Swal.fire({
                        icon: 'error',
                        title: '<?= __("Failed") ?>',
                        text: '<?= __("Failed to proccess sales") ?>',
                    });
                    }
                },
                error: function(error) {
                    console.error(error);
                }
            });

            // Now you have an array of selected products with id, quantity, and price
            // You can use this array for further processing.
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

    // Function to update the product list based on category and brand
    function updateProductList(categoryId, brandId) {
        // Use AJAX to fetch filtered products from the server
        $.ajax({
            type: "POST",
            url: "<?php echo $this->Url->build(['controller' => 'Products', 'action' => 'getFilteredProductsAjax']); ?>",
            data: { categoryId: categoryId, brandId: brandId },
            headers: {
                'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
            },
            dataType: "json",
            success: function(response) {
                if (response.data.passed) {
                    // Update the product list with filtered products
                    console.log(response.data.products);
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
            const productCard = `<div class="col-md-6 mb-3 product-card" data-product-id="${product.id}" data-product-price="${product.price}">
                                    <div class="bg-light border rounded p-3 h-100">
                                        ${product.name}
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
            console.log(selectedProductIdsArray);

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