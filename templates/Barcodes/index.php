<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\Barcode> $barcodes
 */
?>
<div class="barcodes index content">
    <?= $this->Html->link(__('New Barcode'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Barcodes') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('id') ?></th>
                    <th><?= $this->Paginator->sort('product_id') ?></th>
                    <th><?= $this->Paginator->sort('barcode_value') ?></th>
                    <th><?= $this->Paginator->sort('is_primary') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($barcodes as $barcode): ?>
                <tr>
                    <td><?= $this->Number->format($barcode->id) ?></td>
                    <td><?= $barcode->hasValue('product') ? $this->Html->link($barcode->product->name, ['controller' => 'Products', 'action' => 'view', $barcode->product->id]) : '' ?></td>
                    <td><?= h($barcode->barcode_value) ?></td>
                    <td><?= h($barcode->is_primary) ?></td>
                    <td><?= h($barcode->created) ?></td>
                    <td><?= h($barcode->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $barcode->id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $barcode->id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $barcode->id], ['confirm' => __('Are you sure you want to delete # {0}?', $barcode->id)]) ?>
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
