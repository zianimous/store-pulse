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
            <?= $this->Form->postLink(
                __('Delete'),
                ['action' => 'delete', $storeSetting->store_id],
                ['confirm' => __('Are you sure you want to delete # {0}?', $storeSetting->store_id), 'class' => 'side-nav-item']
            ) ?>
            <?= $this->Html->link(__('List Store Settings'), ['action' => 'index'], ['class' => 'side-nav-item']) ?>
        </div>
    </aside>
    <div class="column column-80">
        <div class="storeSettings form content">
            <?= $this->Form->create($storeSetting) ?>
            <fieldset>
                <legend><?= __('Edit Store Setting') ?></legend>
                <?php
                    echo $this->Form->control('default_timezone');
                    echo $this->Form->control('currency');
                    echo $this->Form->control('contact_email');
                    echo $this->Form->control('slogan');
                    echo $this->Form->control('name_in_header');
                    echo $this->Form->control('company_name');
                    echo $this->Form->control('company_logo');
                    echo $this->Form->control('company_address');
                    echo $this->Form->control('company_phone');
                    echo $this->Form->control('maintenance_mode');
                    echo $this->Form->control('auto_passage');
                    echo $this->Form->control('auto_passage_date', ['empty' => true]);
                    echo $this->Form->control('exercise_database_name');
                    echo $this->Form->control('print_order_date');
                    echo $this->Form->control('print_product_details');
                    echo $this->Form->control('print_totals');
                    echo $this->Form->control('print_company_logo');
                    echo $this->Form->control('print_company_info');
                    echo $this->Form->control('print_footer_note');
                    echo $this->Form->control('include_barcode');
                    echo $this->Form->control('include_qr_code');
                    echo $this->Form->control('include_product_name');
                    echo $this->Form->control('include_price');
                    echo $this->Form->control('include_serial_number');
                    echo $this->Form->control('discount_calculation_method');
                    echo $this->Form->control('max_discount_percentage');
                ?>
            </fieldset>
            <?= $this->Form->button(__('Submit')) ?>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
