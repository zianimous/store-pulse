<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Collection $collection
 * @var \Cake\Collection\CollectionInterface|string[] $stores
 */

?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Add Collection') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($collection, ['type' => 'file']) ?>
        <input type="hidden" name="store_id" value="<?=$currentStore->id?>">
        <div class="row">
            <div class="col-sm-12">
                <?= $this->Form->control('title', [
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-10">
                <?= $this->Form->control('banner', [
                    'type' => 'file',
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
            <div class="col-sm-2">
                <?= $this->Form->control('banner_has_full_info', [
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <?= $this->Form->control('description', [
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <?= $this->Form->control('is_active', [
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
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
