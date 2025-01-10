<!-- templates/Settings/index.php -->
<div class="row">
    <div class="col-md-12">

        <!-- General Settings Card -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#collapseGeneralSettings" class="d-block card-header py-3" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="collapseGeneralSettings">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('General Settings') ?></h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse show" id="collapseGeneralSettings">
                <div class="card-body">
                    <?= $this->Form->create(null, ['url' => ['action' => 'save'], 'class' => 'user']) ?>
                    <fieldset>
                        <div class="form-group">
                            <?= $this->Form->control('settings.companyName', [
                                'label' => 'Site Name',
                                'class' => 'form-control form-control-user',
                                'value' => $settings['companyName']
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.maintenance_mode', [
                                'label' => 'Maintenance Mode',
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'checked' => $settings['maintenance_mode']
                            ]) ?>
                            <label class="form-check-label" for="settings-maintenance_mode"><?= __('Enable Maintenance Mode') ?></label>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.default_timezone', [
                                'label' => 'Default Timezone',
                                'class' => 'form-control form-control-user',
                                'value' => $settings['default_timezone']
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.contact_email', [
                                'label' => 'Contact Email',
                                'class' => 'form-control form-control-user',
                                'value' => $settings['contact_email']
                            ]) ?>
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>

        <!-- Print Settings Card -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#collapsePrintSettings" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapsePrintSettings">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('Print Settings') ?></h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse" id="collapsePrintSettings">
                <div class="card-body">
                <div style="width: 42mm; height: 32mm; margin: 1mm auto; padding-top:0.2em; border: 0px dashed #000; text-align: center; font-family: Arial, sans-serif; font-size: 12pt; line-height: 1.2;"><strong>33 wat</strong><br><span class="libre-barcode-ean13-text-regular">0000159605750</span><br><strong><span>2000.00 DA</span></strong></div>
                    <fieldset>
                        <div class="form-group">
                            <?= $this->Form->control('settings.name_in_header', [
                                'label' => 'Name displayed in the header',
                                'type' => 'text',
                                'class' => 'form-control form-control-user',
                                'value' => $settings['name_in_header']
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.company_logo', [
                                'label' => 'Logo',
                                'type' => 'file',
                                'class' => 'form-control form-control-user',
                                'value' => $settings['company_logo']
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.currency', [
                                'label' => 'Currency',
                                'type' => 'text',
                                'class' => 'form-control form-control-user',
                                'value' => $settings['currency']
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.print_order_date', [
                                'label' => 'Include Order Date',
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'checked' => $settings['print_order_date']
                            ]) ?>
                            <label class="form-check-label" for="settings-print_order_date"><?= __('Include Order Date') ?></label>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.print_product_details', [
                                'label' => 'Include Product Details',
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'checked' => $settings['print_product_details']
                            ]) ?>
                            <label class="form-check-label" for="settings-print_product_details"><?= __('Include Product Details') ?></label>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.print_totals', [
                                'label' => 'Include Totals',
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'checked' => $settings['print_totals']
                            ]) ?>
                            <label class="form-check-label" for="settings-print_totals"><?= __('Include Totals') ?></label>
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>

        <!-- Ticket Print Settings Card -->
        <div class="card shadow mb-4">
            <!-- Card Header - Accordion -->
            <a href="#collapseTicketPrintSettings" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="false" aria-controls="collapseTicketPrintSettings">
                <h6 class="m-0 font-weight-bold text-primary"><?= __('Ticket Print Settings') ?></h6>
            </a>
            <!-- Card Content - Collapse -->
            <div class="collapse" id="collapseTicketPrintSettings">
                <div class="card-body">
                    <fieldset>
                        <div class="form-group">
                            <?= $this->Form->control('settings.include_barcode', [
                                'label' => 'Include Barcode',
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'checked' => $settings['include_barcode']
                            ]) ?>
                            
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.include_qr_code', [
                                'label' => 'Include QR Code',
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'checked' => $settings['include_qr_code']
                            ]) ?>
                            
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.include_product_name', [
                                'label' => 'Include Product Name',
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'checked' => $settings['include_product_name']
                            ]) ?>
                        </div>
                        <div class="form-group">
                            <?= $this->Form->control('settings.include_price', [
                                'label' => 'Include Price',
                                'type' => 'checkbox',
                                'class' => 'form-check-input',
                                'checked' => $settings['include_price']
                            ]) ?>
                            
                        </div>
                    </fieldset>
                </div>
            </div>
        </div>

        <!-- Save Button -->
        <div class="col-sm-12">
            <button id="submit-info" type="submit" class="btn btn-primary btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-save"></i>
                </span>
                <span class="text"><?= __('Save Settings') ?></span>
            </button>
            <a id="submit-info" href="<?= $this->Url->build(['action' => 'advanced']) ?>" class="btn btn-secondary btn-icon-split">
                <span class="icon text-white-50">
                    <i class="fas fa-arrow-right"></i>
                </span>
                <span class="text"><?= __('Advanced') ?></span>
            </a>
            <?= $this->Form->end() ?>
        </div>
    </div>
</div>
