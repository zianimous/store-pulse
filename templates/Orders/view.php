<!-- src/Template/Orders/view.ctp -->

<h1><?= h('Order Details - ' . $order->order_date) ?></h1>

<div class="card">
    <div class="card-header">
        Product Details
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="thead-dark">
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>PMP</th>
                        <th>Unit Price</th>
                        <th>TTC</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($order->products_orders as $productOrder) : ?>
                        <tr>
                            <td><?= h($productOrder->product->name) ?></td>
                            <td><?= h($productOrder->quantity) ?></td>
                            <td><?= h($productOrder->pmp) ?></td>
                            <td><?= h($productOrder->ttc / $productOrder->quantity) ?></td>
                            <td><?= h($productOrder->ttc) ?></td>
                        </tr>
                        <!-- Display other product details as needed -->
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="4" class="text-right">Order Totals</th>
                        <td><?= h($order->total_ttc) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>

<?= $this->Html->link('Back', ['action' => 'index'], ['class' => 'btn btn-secondary mt-3']) ?>
