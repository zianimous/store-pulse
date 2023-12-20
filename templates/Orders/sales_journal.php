<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <div class="row align-items-center">
            <div class="col-sm-5">
                <h6 class="m-0 font-weight-bold text-dark"><?= __('Sales Journal') ?></h6>
            </div>
            <div class="col-md-6">
                <?= $this->Form->create(null, ['id' => 'searchForm', 'type' => 'post']); ?>
                    <?= $this->Form->control('date', [
                        'label' => false,
                        'class' => 'form-control bg-light border-0 small',
                        'placeholder' => __('Date'),
                        'value' => $selectedDate,
                        'type' => 'date',
                        'id' => 'date'
                    ]); ?>
            </div>
            <div class="col-sm-1">
                        <a href="javascript:void(0);" class="btn btn-secondary" onclick="submitForm();"><i class="fas fa-search"></i></a>
                    </div>
                <?= $this->Form->end(); ?>
        </div>
    </div>
    <div class="card-body">
        <?php foreach ($journal as $date => $sales): ?>
            <table class="table  rounded">
                <thead>
                    <tr>
                        <th class="bg-dark text-white" colspan="7"><?= $date ?></th>
                    </tr>
                    <tr>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Brand</th>
                        <th>Unit Price</th>
                        <th>PMP</th>
                        <th>Quantity</th>
                        <th>TTC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalQuantity = 0;
                        $totalTtc = 0;
                    ?>
                    <?php foreach ($sales as $sale): ?>
                        <?php foreach ($sale->products_orders as $productOrder): ?>
                            <tr>
                                <?php if ($productOrder->product): ?>
                                    <td><?= h($productOrder->product->product_category->category_name) ?></td>
                                    <td><?= h($productOrder->product->product_brand->brand_name) ?></td>
                                    <td><?= h($productOrder->product->name) ?></td>
                                    <td><?= h($productOrder->pmp) ?></td>
                                    <td><?= h($productOrder->unit_price) ?></td>
                                    <td><?= h($productOrder->quantity) ?></td>
                                    <td><?= h($productOrder->ttc) ?></td>
                                <?php endif; ?>
                            </tr>
                            <?php
                                $totalQuantity += $productOrder->quantity;
                                $totalTtc += $productOrder->ttc;
                            ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-secondary text-white">
                        <td colspan="5">Totals:</td>
                        <td><?= h($totalQuantity) ?></td>
                        <td><?= h($totalTtc) ?></td>
                    </tr>
                </tfoot>
            </table><br><hr><br>
        <?php endforeach; ?>
    </div>
</div>
<script>
    function submitForm() {
        var form = document.getElementById('searchForm');
        var dateInput = document.getElementById('date');
        var selectedDate = dateInput.value;

        if (selectedDate.trim() !== '') {
            var url = '<?= $this->Url->build(['controller' => 'Orders', 'action' => 'salesJournal']) ?>?date=' + selectedDate;
            window.location.href = url;
        } else {
            Swal.fire({
                icon: 'error',
                title: '<?= __("Failed") ?>',
                text: '<?= __("Please select a date.") ?>',
            });
        }
    }
</script>