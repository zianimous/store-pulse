<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Order $order
 * @var string[]|\Cake\Collection\CollectionInterface $customers
 * @var string[]|\Cake\Collection\CollectionInterface $suppliers
 * @var string[]|\Cake\Collection\CollectionInterface $products
 * @var string[]|\Cake\Collection\CollectionInterface $productsOrders
 */
?>
<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <?= $this->Form->create($order) ?>
                <fieldset>
                    <legend><?= __('Edit Order') ?></legend>
                    <?php
                        echo $this->Form->control('order_date', ['class' => 'form-control']);
                        echo $this->Form->control('total_quantity', ['class' => 'form-control', 'disabled' => true]);
                        echo $this->Form->control('total_ht', ['class' => 'form-control', 'disabled' => true]);
                        echo $this->Form->control('total_tva', ['class' => 'form-control', 'disabled' => true]);
                        echo $this->Form->control('total_ttc', ['class' => 'form-control', 'disabled' => true]);
                        echo $this->Form->control('total_discount', ['class' => 'form-control', 'disabled' => true]);
                    ?>
                </fieldset>

                <!-- Products Table -->
                <fieldset>
                    <legend><?= __('Edit Products') ?></legend>
                    <table class="table">
                        <thead>
                            <tr>
                                <th><?= __('Product') ?></th>
                                <th><?= __('Quantity Sold') ?></th>
                                <th><?= __('Unit Price') ?></th>
                                <!-- Add more columns as needed -->
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productsOrders as $productsOrder): 
                                ?>
                                <tr>
                                    <td><?= $this->Form->control('productsOrders.' . $productsOrder->id . '.name', ['options' => $products, 'class' => 'form-control bg-light border-0 small select-2 product-select', 'value' => $productsOrder->product->id]) ?></td>
                                    <td><?= $this->Form->control('productsOrders.' . $productsOrder->id . '.quantity', ['class' => 'form-control', 'value' => $productsOrder->quantity, 'type' => 'number']) ?></td>
                                    <td><?= $this->Form->control('productsOrders.' . $productsOrder->id . '.price', ['class' => 'form-control', 'value' => $productsOrder->ht / $productsOrder->quantity, 'type' => 'number']) ?></td>
                                    <input type="hidden" name="productsOrders[<?= $productsOrder->id ?>][oldProductId]" value="<?=$productsOrder->product_id?>">
                                    <input type="hidden" name="productsOrders[<?= $productsOrder->id ?>][oldProductQuantity]" value="<?=$productsOrder->quantity?>">
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </fieldset>

                <?= $this->Form->button(__('Submit'), ['class' => 'btn btn-primary']) ?>
                <?= $this->Form->end() ?>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        // Update price when product selection changes
        $('.product-select').change(function() {
            var productId = $(this).val();
            var rowId = $(this).closest('tr').find('input[name*=\'productsOrders\']').attr('name').match(/\d+/)[0];

            // Make an AJAX request to get the price of the selected product
            $.ajax({
                type: "post",
                url: "<?php echo $this->Url->build(['controller' => 'Products', 'action' => 'getFilteredProductsAjax']); ?>",
                data: {
                    productId: productId
                },
                headers: {
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                },
                dataType: "json",
                success: function(data) {
                    if (data.data.passed) {
                        let productSelected = data.data.products[0];
                        $('input[name="productsOrders[' + rowId + '][price]"]').val(productSelected.price);
                    }
                    // Update the price field in the current row
                },
                error: function() {
                    console.error('Error fetching product price.');
                }
            });
        });
    });
</script>
