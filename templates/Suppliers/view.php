<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Supplier $supplier
 */
$supplierTotalSales = 0;
$supplierTotalRemainingCredit = 0;
?>
<div class="container mt-4">
    <div class="card">
        <div class="card-header text-white">
            <ul class="nav nav-tabs card-header-tabs" id="supplierTabs">
                <li class="nav-item">
                    <a class="nav-link active" id="details-tab" data-bs-toggle="tab" href="#"><?= __('Supplier Details') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="orders-tab" data-bs-toggle="tab" href="#"><?= __('Related Orders') ?></a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="billing-tab" data-bs-toggle="tab" href="#"><?= __('Billing Summary') ?></a>
                </li>
            </ul>
        </div>
        <div class="card-body">
            <div class="tab-content">
                <!-- supplier Details Tab -->
                <div class="tab-pane fade show active" id="details">
                    <table class="table table-bordered">
                        <tbody>
                            <tr>
                                <th><?= __('Name') ?></th>
                                <td><?= h($supplier->name) ?></td>
                            </tr>
                            <tr>
                                <th><?= __('Phone') ?></th>
                                <td><?= h($supplier->phone) ?></td>
                            </tr>
                            <tr>
                                <th><?= __('Email') ?></th>
                                <td><?= h($supplier->email) ?></td>
                            </tr>
                            <tr>
                                <th><?= __('Id') ?></th>
                                <td><?= $this->Number->format($supplier->id) ?></td>
                            </tr>
                            <tr>
                                <th><?= __('Contact Id') ?></th>
                                <td><?= $supplier->contact_id === null ? '-' : $this->Number->format($supplier->contact_id) ?></td>
                            </tr>
                            <tr>
                                <th><?= __('Created At') ?></th>
                                <td><?= h($supplier->created_at) ?></td>
                            </tr>
                            <tr>
                                <th><?= __('Modified At') ?></th>
                                <td><?= h($supplier->modified_at) ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Related Orders Tab -->
                <div class="tab-pane fade " id="orders">
                    <?php if (!empty($supplier->orders)) : ?>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th><?= __('Order Date') ?></th>
                                        <th><?= __('Total Quantity') ?></th>
                                        <th><?= __('Total HT') ?></th>
                                        <th><?= __('Total TVA') ?></th>
                                        <th><?= __('Total TTC') ?></th>
                                        <th><?= __('Total Discount') ?></th>
                                        <th><?= __('Modified At') ?></th>
                                        <th class="text-center"><?= __('Actions') ?></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($supplier->orders as $order) : 
                                        $supplierTotalSales += $order->total_ttc;
                                        $supplierTotalRemainingCredit += $order->remaining;
                                        ?>
                                        <tr>
                                            <td><?= h($order->order_date) ?></td>
                                            <td><?= h($order->total_quantity) ?></td>
                                            <td><?= h($order->total_ht) ?></td>
                                            <td><?= h($order->total_tva) ?></td>
                                            <td><?= h($order->total_ttc) ?></td>
                                            <td><?= h($order->total_discount) ?></td>
                                            <td><?= h($order->modified_at) ?></td>
                                            <td class="text-center">
                                                <div class="btn-group">
                                                    <?= $this->Html->link(__('View'), ['controller' => 'Orders', 'action' => 'view', $order->id], ['class' => 'btn btn-primary btn-sm']) ?>
                                                    <?= $this->Html->link(__('Edit'), ['controller' => 'Orders', 'action' => 'edit', $order->id], ['class' => 'btn btn-warning btn-sm']) ?>
                                                    <?= $this->Form->postLink(__('Delete'), ['controller' => 'Orders', 'action' => 'delete', $order->id], ['confirm' => __('Are you sure you want to delete # {0}?', $order->id), 'class' => 'btn btn-danger btn-sm']) ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else : ?>
                        <p class="text-muted"><?= __('No related orders found.') ?></p>
                    <?php endif; ?>
                </div>
                <div class="tab-pane fade " id="billing">
                <table class="table table-bordered">
                    <tbody>
                        <tr>
                            <th><?= __('Total Purchased') ?></th>
                            <td><?= h($supplierTotalSales) ?> <?= __($settings['currency']) ?></td>
                        </tr>
                        <tr>
                            <th><?= __('Credit Due') ?></th>
                            <td><?= h($supplierTotalRemainingCredit) ?> <?= __($settings['currency']) ?></td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
jQuery(document).ready(function() {
    function switchTab(tabToShow) {
        $('#details, #orders, #billing').removeClass('show active'); // Hide all sections
        $('#' + tabToShow).addClass('show active'); // Show the selected section

        $('#details-tab, #orders-tab, #billing-tab').removeClass('active'); // Remove active class from all tabs
        $('#' + tabToShow + '-tab').addClass('active'); // Add active class to the clicked tab
    }

    $('#details-tab').on('click', function () {
        event.preventDefault();
        switchTab('details');
    });

    $('#orders-tab').on('click', function () {
        switchTab('orders');
    });

    $('#billing-tab').on('click', function () {
        switchTab('billing');
    });
});


</script>