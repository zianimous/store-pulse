<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Barcode $barcode
 * @var string[]|\Cake\Collection\CollectionInterface $products
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $barcode->id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $barcode->id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Barcodes'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="barcodes form content">
            <?= $this->Form->create($barcode) ?>
            <fieldset>
                <legend><?= __('Edit Barcode') ?></legend>
                <?php
                    echo $this->Form->control('product_id', ['options' => $products]);
                    echo $this->Form->control('barcode_value');
                    echo $this->Form->control('is_primary');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
