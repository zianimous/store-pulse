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
                        <th class="bg-dark text-white" colspan="9"><?= $date ?></th>
                    </tr>
                    <tr>
                        <th><?=__('Category')?></th>
                        <th><?=__('Brand')?></th>
                        <th><?=__('Product Name')?></th>
                        <th><?=__('PMP')?></th>
                        <th><?=__('Unit Price')?></th>
                        <th><?=__('Profit')?></th>
                        <th><?=__('Quantity')?></th>
                        <th><?=__('TTC')?></th>
                        <th><?=__('Total profit')?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $totalQuantity = 0;
                        $totalTtc = 0;
                        $totalProfit = 0;
                    ?>
                    <?php foreach ($sales as $sale): ?>
                        <?php foreach ($sale->products_orders as $productOrder): 
                            $unitPrice = floatval($productOrder->ht) / floatval($productOrder->quantity);
                            $pmp = !empty($productOrder->pmp) ? $productOrder->pmp : $productOrder->product->last_buy_price;
                            
                            $totalProfit += ($unitPrice - $pmp) * $productOrder->quantity;
                            ?>
                            <tr>
                                <?php if ($productOrder->product): ?>
                                    <td><?= !empty($productOrder->product->product_category) ? h($productOrder->product->product_category->category_name) : "" ?></td>
                                    <td><?= !empty($productOrder->product->product_brand) ? h($productOrder->product->product_brand->brand_name) : "" ?></td>
                                    <td><?= h($productOrder->product->name) ?></td>
                                    <td><?= $this->Math->format(floatval($pmp)) ;
                                    ?></td>
                                    <td><?= $this->Math->format(floatval($unitPrice)) ?></td>
                                    <td><?= $this->Math->format(floatval($unitPrice) - floatval($pmp)) ?></td>
                                    <td><?= $this->Math->format(floatval($productOrder->quantity)) ?></td>
                                    <td><?= $this->Math->format(floatval($productOrder->ttc)) ?></td>
                                    <td><?= $this->Math->format((floatval($unitPrice) - floatval($pmp)) * floatval($productOrder->quantity)) ?></td>
                                <?php endif; ?>
                            </tr>
                            <?php
                                $totalQuantity += floatval($productOrder->quantity);
                                $totalTtc += floatval($productOrder->ttc);
                            ?>
                        <?php endforeach; ?>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr class="bg-secondary text-white">
                        <td colspan="6"><?=__('Totals')?>:</td>
                        <td><?= $this->Math->format($totalQuantity) ?></td>
                        <td><?= $this->Math->format($totalTtc) ?></td>
                        <td><?= $this->Math->format($totalProfit) ?></td>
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