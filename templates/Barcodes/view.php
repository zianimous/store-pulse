<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Barcode $barcode
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Barcode'), ['action' => 'edit', $barcode->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Barcode'), ['action' => 'delete', $barcode->id], ['confirm' => __('Are you sure you want to delete # {0}?', $barcode->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Barcodes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Barcode'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="barcodes view content">
            <h3><?= h($barcode->barcode_value) ?></h3>
            <table>
                <tr>
                    <th><?= __('Product') ?></th>
                    <td><?= $barcode->hasValue('product') ? $this->Html->link($barcode->product->name, ['controller' => 'Products', 'action' => 'view', $barcode->product->id]) : '' ?></td>
                </tr>
                <tr>
                    <th><?= __('Barcode Value') ?></th>
                    <td><?= h($barcode->barcode_value) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($barcode->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($barcode->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($barcode->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Is Primary') ?></th>
                    <td><?= $barcode->is_primary ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
