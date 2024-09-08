
    <div class="container">
        <div class="header">
            <h1>Receipt</h1>
        </div>
        <div class="order-details">
            <table>
                <tr>
                    <th>Order ID:</th>
                    <td><?= h($order->id); ?></td>
                </tr>
                <tr>
                    <th>Date:</th>
                    <td><?= h($order->created); ?></td>
                </tr>
                <tr>
                    <th>Customer Name:</th>
                    <td><?= h($order->customer_name); ?></td>
                </tr>
                <tr>
                    <th>Customer Email:</th>
                    <td><?= h($order->customer_email); ?></td>
                </tr>
            </table>
        </div>
        <div class="products-table">
            <table>
                <thead>
                    <tr>
                        <th>Product Name</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    foreach ($orderProducts as $product) : ?>
                        <tr>
                            <td><?= h($product->name); ?></td>
                            <td><?= h($product->quantity); ?></td>
                            <td><?= h(number_format($product->price, 2)); ?></td>
                            <td><?= h(number_format($product->quantity * $product->price, 2)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <div class="footer">
            <p><strong>Total Quantity:</strong> <?= h($order->total_quantity); ?></p>
            <p><strong>Total Price:</strong> <?= h(number_format($order->total_price, 2)); ?></p>
        </div>
    </div>

