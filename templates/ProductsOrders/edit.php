<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductsOrder $productsOrder
 * @var string[]|\Cake\Collection\CollectionInterface $orders
 * @var string[]|\Cake\Collection\CollectionInterface $products
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $productsOrder->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $productsOrder->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Products Orders'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="productsOrders form content">
            <?= $this->Form->create($productsOrder) ?>
            <fieldset>
                <legend><?= __('Edit Products Order') ?></legend>
                <?php
                    echo $this->Form->control('order_id', ['options' => $orders]);
                    echo $this->Form->control('product_id', ['options' => $products]);
                    echo $this->Form->control('quantity');
                    echo $this->Form->control('pmp');
                    echo $this->Form->control('ht');
                    echo $this->Form->control('tva');
                    echo $this->Form->control('ttc');
                    echo $this->Form->control('created_at');
                    echo $this->Form->control('modified_at');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
