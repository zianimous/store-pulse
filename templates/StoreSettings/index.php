<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\StoreSetting> $storeSettings
 */
?>
<div class="storeSettings index content">
    <?= $this->Html->link(__('New Store Setting'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Store Settings') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('store_id') ?></th>
                    <th><?= $this->Paginator->sort('default_timezone') ?></th>
                    <th><?= $this->Paginator->sort('currency') ?></th>
                    <th><?= $this->Paginator->sort('contact_email') ?></th>
                    <th><?= $this->Paginator->sort('slogan') ?></th>
                    <th><?= $this->Paginator->sort('name_in_header') ?></th>
                    <th><?= $this->Paginator->sort('company_name') ?></th>
                    <th><?= $this->Paginator->sort('company_logo') ?></th>
                    <th><?= $this->Paginator->sort('company_address') ?></th>
                    <th><?= $this->Paginator->sort('company_phone') ?></th>
                    <th><?= $this->Paginator->sort('maintenance_mode') ?></th>
                    <th><?= $this->Paginator->sort('auto_passage') ?></th>
                    <th><?= $this->Paginator->sort('auto_passage_date') ?></th>
                    <th><?= $this->Paginator->sort('exercise_database_name') ?></th>
                    <th><?= $this->Paginator->sort('print_order_date') ?></th>
                    <th><?= $this->Paginator->sort('print_product_details') ?></th>
                    <th><?= $this->Paginator->sort('print_totals') ?></th>
                    <th><?= $this->Paginator->sort('print_company_logo') ?></th>
                    <th><?= $this->Paginator->sort('print_company_info') ?></th>
                    <th><?= $this->Paginator->sort('print_footer_note') ?></th>
                    <th><?= $this->Paginator->sort('include_barcode') ?></th>
                    <th><?= $this->Paginator->sort('include_qr_code') ?></th>
                    <th><?= $this->Paginator->sort('include_product_name') ?></th>
                    <th><?= $this->Paginator->sort('include_price') ?></th>
                    <th><?= $this->Paginator->sort('include_serial_number') ?></th>
                    <th><?= $this->Paginator->sort('discount_calculation_method') ?></th>
                    <th><?= $this->Paginator->sort('max_discount_percentage') ?></th>
                    <th><?= $this->Paginator->sort('created') ?></th>
                    <th><?= $this->Paginator->sort('modified') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($storeSettings as $storeSetting): ?>
                <tr>
                    <td><?= h($storeSetting->store_id) ?></td>
                    <td><?= h($storeSetting->default_timezone) ?></td>
                    <td><?= h($storeSetting->currency) ?></td>
                    <td><?= h($storeSetting->contact_email) ?></td>
                    <td><?= h($storeSetting->slogan) ?></td>
                    <td><?= h($storeSetting->name_in_header) ?></td>
                    <td><?= h($storeSetting->company_name) ?></td>
                    <td><?= h($storeSetting->company_logo) ?></td>
                    <td><?= h($storeSetting->company_address) ?></td>
                    <td><?= h($storeSetting->company_phone) ?></td>
                    <td><?= h($storeSetting->maintenance_mode) ?></td>
                    <td><?= h($storeSetting->auto_passage) ?></td>
                    <td><?= h($storeSetting->auto_passage_date) ?></td>
                    <td><?= h($storeSetting->exercise_database_name) ?></td>
                    <td><?= h($storeSetting->print_order_date) ?></td>
                    <td><?= h($storeSetting->print_product_details) ?></td>
                    <td><?= h($storeSetting->print_totals) ?></td>
                    <td><?= h($storeSetting->print_company_logo) ?></td>
                    <td><?= h($storeSetting->print_company_info) ?></td>
                    <td><?= h($storeSetting->print_footer_note) ?></td>
                    <td><?= h($storeSetting->include_barcode) ?></td>
                    <td><?= h($storeSetting->include_qr_code) ?></td>
                    <td><?= h($storeSetting->include_product_name) ?></td>
                    <td><?= h($storeSetting->include_price) ?></td>
                    <td><?= h($storeSetting->include_serial_number) ?></td>
                    <td><?= $storeSetting->discount_calculation_method === null ? '' : $this->Number->format($storeSetting->discount_calculation_method) ?></td>
                    <td><?= $storeSetting->max_discount_percentage === null ? '' : $this->Number->format($storeSetting->max_discount_percentage) ?></td>
                    <td><?= h($storeSetting->created) ?></td>
                    <td><?= h($storeSetting->modified) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $storeSetting->store_id]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $storeSetting->store_id]) ?>
                        <?= $this->Form->postLink(__('Delete'), ['action' => 'delete', $storeSetting->store_id], ['confirm' => __('Are you sure you want to delete # {0}?', $storeSetting->store_id)]) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>
