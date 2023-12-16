<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductBrand $productBrand
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Product Brand'), ['action' => 'edit', $productBrand->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Product Brand'), ['action' => 'delete', $productBrand->id], ['confirm' => __('Are you sure you want to delete # {0}?', $productBrand->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Product Brands'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Product Brand'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productBrands view content">
            <h3><?= h($productBrand->brand_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Brand Name') ?></th>
                    <td><?= h($productBrand->brand_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Logo') ?></th>
                    <td><?= h($productBrand->logo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($productBrand->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created At') ?></th>
                    <td><?= h($productBrand->created_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified At') ?></th>
                    <td><?= h($productBrand->modified_at) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
