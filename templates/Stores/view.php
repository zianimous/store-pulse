<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Store $store
 */
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><?= h($store->name) ?></h2>
        <div class="d-flex align-items-center">
            
            <?= $this->Html->link(__('Edit'), ['action' => 'edit', $store->id], ['class' => 'btn btn-outline-primary me-2 mr-1']) ?>
            <?= $this->Html->link(__('Settings'), ['action' => 'settings', $store->id], ['class' => 'btn btn-outline-secondary me-2 mr-1']) ?>
            <?= $this->Html->link(
                __('View Public Store'),
                ['controller' => 'Stores', 'action' => 'publicView', $store->id],
                ['class' => 'btn btn-outline-success me-2 mr-1', 'target' => '_blank']
            ) ?>
            <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $store->id], [
                'confirm' => __('Are you sure you want to delete # {0}?', $store->name),
                'class' => 'btn btn-outline-danger '
            ]) ?>
        </div>
    </div>


    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title"><?= __('Store Details') ?></h5>
            <div class="row">
                <div class="col-md-6">
                    <p><strong><?= __('User') ?>:</strong>
                        <?= $store->hasValue('user') ? $this->Html->link($store->user->username, ['controller' => 'Users', 'action' => 'view', $store->user->id]) : __('N/A') ?>
                    </p>
                    <p><strong><?= __('Slug') ?>:</strong> <?= h($store->slug) ?></p>
                    <p><strong><?= __('Currency') ?>:</strong> <?= h($store->currency) ?></p>
                    <p><strong><?= __('Timezone') ?>:</strong> <?= h($store->timezone) ?></p>
                    <p><strong><?= __('Is Active') ?>:</strong> <?= $store->is_active ? __('Yes') : __('No') ?></p>
                    <p><strong><?= __('Created') ?>:</strong> <?= h($store->created) ?></p>
                    <p><strong><?= __('Modified') ?>:</strong> <?= h($store->modified) ?></p>
                </div>
                <div class="col-md-6">
                    <p><strong><?= __('Primary Color') ?>:</strong>
                        <span class="badge rounded-pill text-bg-light" style="background-color: <?= h($store->primary_color) ?>;">
                            <?= h($store->primary_color) ?>
                        </span>
                    </p>
                    <p><strong><?= __('Custom Domain') ?>:</strong> <?= h($store->custom_domain) ?></p>
                    <p><strong><?= __('Type') ?>:</strong> <?= h($store->type) ?></p>
                    <p><strong><?= __('ID') ?>:</strong> <?= $this->Number->format($store->id) ?></p>
                </div>
            </div>
        </div>
    </div>

    <?php if (!empty($store->description)): ?>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <h5 class="card-title"><?= __('Description') ?></h5>
                <blockquote class="blockquote text-muted">
                    <?= $this->Text->autoParagraph(h($store->description)) ?>
                </blockquote>
            </div>
        </div>
    <?php endif; ?>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <h5 class="card-title"><?= __('Media') ?></h5>
            <div class="row">
                <?php if (!empty($store->logo_url)): ?>
                    <div class="col-md-6 mb-3">
                        <h6><?= __('Logo') ?></h6>
                        <img src="<?= h($store->logo_url) ?>" alt="Store Logo" class="img-fluid border rounded p-2">
                    </div>
                <?php endif; ?>
                <?php if (!empty($store->cover_image_url)): ?>
                    <div class="col-md-6 mb-3">
                        <h6><?= __('Cover Image') ?></h6>
                        <img src="<?= h($store->cover_image_url) ?>" alt="Cover Image" class="img-fluid border rounded p-2">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="mb-4">
        <?= $this->Html->link(__('← Back to Store List'), ['action' => 'index'], ['class' => 'btn btn-link']) ?>
    </div>
</div>