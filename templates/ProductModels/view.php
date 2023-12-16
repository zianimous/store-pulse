<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductModel $productModel
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Product Model'), ['action' => 'edit', $productModel->id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Product Model'), ['action' => 'delete', $productModel->id], ['confirm' => __('Are you sure you want to delete # {0}?', $productModel->id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Product Models'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Product Model'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productModels view content">
            <h3><?= h($productModel->model_name) ?></h3>
            <table>
                <tr>
                    <th><?= __('Model Name') ?></th>
                    <td><?= h($productModel->model_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Id') ?></th>
                    <td><?= $this->Number->format($productModel->id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Brand Id') ?></th>
                    <td><?= $productModel->brand_id === null ? '' : $this->Number->format($productModel->brand_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created At') ?></th>
                    <td><?= h($productModel->created_at) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified At') ?></th>
                    <td><?= h($productModel->modified_at) ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
