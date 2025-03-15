<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 * @var \Cake\Collection\CollectionInterface|string[] $suppliers
 * @var \Cake\Collection\CollectionInterface|string[] $orders
 */
?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Edit') . ' ' . ('Product') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($product, ['type' => 'file']) ?>
        <div class="row">
            <div class="col"><?= $this->Form->control('name', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col"><?= $this->Form->control('quantity', ['class' => 'form-control bg-light border-0 small']); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('price', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col"><?= $this->Form->control('last_buy_price', ['class' => 'form-control bg-light border-0 small']); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('new_quantity', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col"><?= $this->Form->control('new_buy_price', ['class' => 'form-control bg-light border-0 small']); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('brand_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $brands, 'empty' => true]); ?></div>
            <div class="col"><?= $this->Form->control('model_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $models, 'empty' => true]); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('supplier_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $suppliers, 'empty' => true]); ?></div>
            <div class="col"><?= $this->Form->control('category_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $categories, 'empty' => true]); ?></div>
        </div>
        <div class="row">
        <div class="col-sm-6"><?= $this->Form->control('description', ['class' => 'form-control bg-light border-0 small']); ?></div>
        <div class="col-sm-6"><?= $this->Form->control('picture', ['type' => 'file', 'class' => 'bg-light border-0 small form-control form-control-lg']) ?></div>
        </div><br>
        <div class="row">
            <div class="col-sm-12">
                <button id="submit-info" type="submit" href="" class="btn btn-success btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-check"></i>
                    </span>
                    <span class="text"><?= __('Submit') ?></span>
                </button>
                <a id="cancel-info" type="link" href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-danger btn-icon-split">
                    <span class="icon text-white-50">
                    <i class="fas fa-times"></i>
                    </span>
                    <span class="text"><?= __('Cancel') ?></span>
                </a>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>