<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductsOrder $productsOrder
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Products Order'), ['action' => 'edit', $productsOrder->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Products Order'), ['action' => 'delete', $productsOrder->id], ['confirm' => __('Are you sure you want to delete # {0}?', $productsOrder->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Products Orders'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Products Order'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productsOrders view content">
            <h3><?= h($productsOrder->id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Order') ?></th>
                    <td><?= $productsOrder->hasValue('order') ? $this->Html->link($productsOrder->order->id, ['controller' => 'Orders', 'action' => 'view', $productsOrder->order->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Product') ?></th>
                    <td><?= $productsOrder->hasValue('product') ? $this->Html->link($productsOrder->product->name, ['controller' => 'Products', 'action' => 'view', $productsOrder->product->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($productsOrder->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Quantity') ?></th>
                    <td><?= $this->Number->format($productsOrder->quantity) ?></td>
                </tr>
                <tr>
                    <th><?= __('Pmp') ?></th>
                    <td><?= $this->Number->format($productsOrder->pmp) ?></td>
                </tr>
                <tr>
                    <th><?= __('Ht') ?></th>
                    <td><?= $this->Number->format($productsOrder->ht) ?></td>
                </tr>
                <tr>
                    <th><?= __('Tva') ?></th>
                    <td><?= $this->Number->format($productsOrder->tva) ?></td>
                </tr>
                <tr>
                    <th><?= __('Ttc') ?></th>
                    <td><?= $this->Number->format($productsOrder->ttc) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created At') ?></th>
                    <td><?= h($productsOrder->created_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified At') ?></th>
                    <td><?= h($productsOrder->modified_at) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
