<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\StoreSetting $storeSetting
 */
?>
<div class="row">
    <aside class="column">
        <div class="side-nav">
            <h4 class="heading"><?= __('Actions') ?></h4>
            <?= $this->Html->link(__('Edit Store Setting'), ['action' => 'edit', $storeSetting->store_id], ['class' => 'side-nav-item']) ?>
            <?= $this->Form->postLink(__('Delete Store Setting'), ['action' => 'delete', $storeSetting->store_id], ['confirm' => __('Are you sure you want to delete # {0}?', $storeSetting->store_id), 'class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('List Store Settings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
            <?= $this->Html->link(__('New Store Setting'), ['action' => 'add'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="storeSettings view content">
            <h3><?= h($storeSetting->store_id) ?></h3>
            <table>
                <tr>
                    <th><?= __('Store Id') ?></th>
                    <td><?= h($storeSetting->store_id) ?></td>
                </tr>
                <tr>
                    <th><?= __('Default Timezone') ?></th>
                    <td><?= h($storeSetting->default_timezone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Currency') ?></th>
                    <td><?= h($storeSetting->currency) ?></td>
                </tr>
                <tr>
                    <th><?= __('Contact Email') ?></th>
                    <td><?= h($storeSetting->contact_email) ?></td>
                </tr>
                <tr>
                    <th><?= __('Slogan') ?></th>
                    <td><?= h($storeSetting->slogan) ?></td>
                </tr>
                <tr>
                    <th><?= __('Name In Header') ?></th>
                    <td><?= h($storeSetting->name_in_header) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company Name') ?></th>
                    <td><?= h($storeSetting->company_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company Logo') ?></th>
                    <td><?= h($storeSetting->company_logo) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company Address') ?></th>
                    <td><?= h($storeSetting->company_address) ?></td>
                </tr>
                <tr>
                    <th><?= __('Company Phone') ?></th>
                    <td><?= h($storeSetting->company_phone) ?></td>
                </tr>
                <tr>
                    <th><?= __('Exercise Database Name') ?></th>
                    <td><?= h($storeSetting->exercise_database_name) ?></td>
                </tr>
                <tr>
                    <th><?= __('Print Footer Note') ?></th>
                    <td><?= h($storeSetting->print_footer_note) ?></td>
                </tr>
                <tr>
                    <th><?= __('Discount Calculation Method') ?></th>
                    <td><?= $storeSetting->discount_calculation_method === null ? '' : $this->Number->format($storeSetting->discount_calculation_method) ?></td>
                </tr>
                <tr>
                    <th><?= __('Max Discount Percentage') ?></th>
                    <td><?= $storeSetting->max_discount_percentage === null ? '' : $this->Number->format($storeSetting->max_discount_percentage) ?></td>
                </tr>
                <tr>
                    <th><?= __('Auto Passage Date') ?></th>
                    <td><?= h($storeSetting->auto_passage_date) ?></td>
                </tr>
                <tr>
                    <th><?= __('Created') ?></th>
                    <td><?= h($storeSetting->created) ?></td>
                </tr>
                <tr>
                    <th><?= __('Modified') ?></th>
                    <td><?= h($storeSetting->modified) ?></td>
                </tr>
                <tr>
                    <th><?= __('Maintenance Mode') ?></th>
                    <td><?= $storeSetting->maintenance_mode ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Auto Passage') ?></th>
                    <td><?= $storeSetting->auto_passage ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Print Order Date') ?></th>
                    <td><?= $storeSetting->print_order_date ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Print Product Details') ?></th>
                    <td><?= $storeSetting->print_product_details ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Print Totals') ?></th>
                    <td><?= $storeSetting->print_totals ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Print Company Logo') ?></th>
                    <td><?= $storeSetting->print_company_logo ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Print Company Info') ?></th>
                    <td><?= $storeSetting->print_company_info ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Include Barcode') ?></th>
                    <td><?= $storeSetting->include_barcode ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Include Qr Code') ?></th>
                    <td><?= $storeSetting->include_qr_code ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Include Product Name') ?></th>
                    <td><?= $storeSetting->include_product_name ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Include Price') ?></th>
                    <td><?= $storeSetting->include_price ? __('Yes') : __('No'); ?></td>
                </tr>
                <tr>
                    <th><?= __('Include Serial Number') ?></th>
                    <td><?= $storeSetting->include_serial_number ? __('Yes') : __('No'); ?></td>
                </tr>
            </table>
        </div>
    </div>
</div>
