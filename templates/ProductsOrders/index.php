<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\ProductsOrder> $productsOrders
 */
?>
<div class="productsOrders index content">
    <?= $this->Html->link(__('New Products Order'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Products Orders') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('order_id') ?></th>
                    <th><?= $this->Paginator->sort('product_id') ?></th>
                    <th><?= $this->Paginator->sort('quantity') ?></th>
                    <th><?= $this->Paginator->sort('pmp') ?></th>
                    <th><?= $this->Paginator->sort('ht') ?></th>
                    <th><?= $this->Paginator->sort('tva') ?></th>
                    <th><?= $this->Paginator->sort('ttc') ?></th>
                    <th><?= $this->Paginator->sort('created_at') ?></th>
                    <th><?= $this->Paginator->sort('modified_at') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($productsOrders as $productsOrder): ?>
                <tr>
                    <td><?= $this->Number->format($productsOrder->id) ?></td>
                    <td><?= $productsOrder->hasValue('order') ? $this->Html->link($productsOrder->order->id, ['controller' => 'Orders', 'action' => 'view', $productsOrder->order->id]) : '' ?></td>
                    <td><?= $productsOrder->hasValue('product') ? $this->Html->link($productsOrder->product->name, ['controller' => 'Products', 'action' => 'view', $productsOrder->product->id]) : '' ?></td>
                    <td><?= $this->Number->format($productsOrder->quantity) ?></td>
                    <td><?= $this->Number->format($productsOrder->pmp) ?></td>
                    <td><?= $this->Number->format($productsOrder->ht) ?></td>
                    <td><?= $this->Number->format($productsOrder->tva) ?></td>
                    <td><?= $this->Number->format($productsOrder->ttc) ?></td>
                    <td><?= h($productsOrder->created_at) ?></td>
                    <td><?= h($productsOrder->modified_at) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $productsOrder->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $productsOrder->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $productsOrder->id], ['confirm' => __('Are you sure you want to delete # {0}?', $productsOrder->id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
