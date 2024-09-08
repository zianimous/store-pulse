<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Supplier $supplier
 */
// dd($this->request->getParam('_locale'));
?>

<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Add supplier') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($supplier) ?>
        <div class="row">
            <div class="col"><?= $this->Form->control('name', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col"><?= $this->Form->control('contact_id', ['class' => 'form-control bg-light border-0 small']); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('phone', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col"><?= $this->Form->control('email', ['class' => 'form-control bg-light border-0 small']); ?></div>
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
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
