<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Product') ?></h6>
    </div>
    <div class="card-body">

        <!-- Nav tabs -->
        <ul class="nav nav-tabs" id="myTabs">
            <li class="nav-item">
                <a class="nav-link active" id="product-tab" data-toggle="tab" href="#product">Product Info</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="orders-tab" data-toggle="tab" href="#orders">Related Orders</a>
            </li>
        </ul>

        <!-- Tab panes -->
        <div class="tab-content mt-2">
            <!-- Product Info Tab -->
            <div class="tab-pane active" id="product">
                <h3><?= h($product->name) ?></h3>
                <table>
                    <tr>
                        <th><?= __('Name') ?></th>
                        <td><?= h($product->name) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Picture') ?></th>
                        <td><?= h($product->picture) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Supplier') ?></th>
                        <td><?= $product->hasValue('supplier') ? $this->Html->link($product->supplier->name, ['controller' => 'Suppliers', 'action' => 'view', $product->supplier->id]) : '' ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Id') ?></th>
                        <td><?= $this->Number->format($product->id) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Quantity') ?></th>
                        <td><?= $this->Number->format($product->quantity) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Price') ?></th>
                        <td><?= $this->Number->format($product->price) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Last Buy Price') ?></th>
                        <td><?= $product->last_buy_price === null ? '' : $this->Number->format($product->last_buy_price) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Category Id') ?></th>
                        <td><?= $product->category_id === null ? '' : $this->Number->format($product->category_id) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Brand Id') ?></th>
                        <td><?= $product->brand_id === null ? '' : $this->Number->format($product->brand_id) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Created At') ?></th>
                        <td><?= h($product->created_at) ?></td>
                    </tr>
                    <tr>
                        <th><?= __('Modified At') ?></th>
                        <td><?= h($product->modified_at) ?></td>
                    </tr>
                </table>
                <div class="text">
                    <strong><?= __('Description') ?></strong>
                    <blockquote>
                        <?= $this->Text->autoParagraph(h($product->description)); ?>
                    </blockquote>
                </div>
            </div>

            <!-- Related Orders Tab -->
            <div class="tab-pane" id="orders">
                <?php if (!empty($product->orders)) : ?>
                    <div class="table-responsive">
                        <table class="table">
                            <!-- ... Related Orders Table Rows ... -->
                        </table>
                    </div>
                <?php else : ?>
                    <p>No related orders found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>