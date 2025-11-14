<?php
/**
 * @var \App\View\AppView $this
 * @var \Cake\Datasource\ResultSetInterface<\App\Model\Entity\SupportMessage> $messages
 */
?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Support Messages') ?></h6>
    </div>
    <div class="card-body">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th><?= __('Created') ?></th>
                    <th><?= __('From') ?></th>
                    <th><?= __('Email') ?></th>
                    <th><?= __('Subject') ?></th>
                    <th><?= __('Status') ?></th>
                    <th><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($messages as $m): ?>
                    <tr>
                        <td><?= h($m->created) ?></td>
                        <td><?= h($m->name) ?></td>
                        <td><?= h($m->email) ?></td>
                        <td><?= h($m->subject) ?></td>
                        <td><?= $m->is_read ? __('Read') : __('New') ?></td>
                        <td>
                            <?= $this->Html->link(__('View'), ['action' => 'view', $m->id], ['class' => 'btn btn-sm btn-primary']) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?= $this->element('pagination') ?>
    </div>
    </div>

