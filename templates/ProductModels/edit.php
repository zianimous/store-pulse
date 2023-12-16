<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ProductModel $productModel
 */
?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Edit') . " " . __('model') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($productModel) ?>
        <div class="row">
            <div class="col-sm-12"><?= $this->Form->control('model_name', ['class' => 'form-control bg-light border-0 small']); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('brand_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $brands, 'empty' => true]); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('category_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $categories, 'empty' => true]); ?></div>
        </div><br>
        <div class="row">
            <div class="col-sm-12">
                <button id="submit-info" type="submit" value="submit" class="btn btn-success btn-icon-split">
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
