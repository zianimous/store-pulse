<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\SupportMessage $message
 */
?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Message from') . ' ' . h($message->name ?? $message->email ?? __('Unknown')) ?></h6>
    </div>
    <div class="card-body">
        <p><strong><?= __('From') ?>:</strong> <?= h($message->name) ?> (<?= h($message->email) ?>)</p>
        <p><strong><?= __('Subject') ?>:</strong> <?= h($message->subject) ?></p>
        <hr>
        <p><?= nl2br(h($message->message)) ?></p>
        <hr>
        <?= $this->Html->link(__('Back'), ['action' => 'index'], ['class' => 'btn btn-secondary']) ?>
    </div>
</div>

