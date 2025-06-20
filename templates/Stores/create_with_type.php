<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Store $store
 */

$storeType = $this->request->getQuery('type'); // Get 'type' from the URL
?>

<div class="container mt-5">
    <!-- Card to hold the wizard form -->
    <div class="card shadow-lg rounded-4">
        <div class="card-body">
        <h3 class="card-title text-center mb-4"><?= __('Create Your Store') ?></h3>

            <!-- Form start -->
            <?= $this->Form->create($store, ['id' => 'store-form']) ?>

            <!-- Step 1: Store Information -->
            <div id="step-1" class="form-step">
                <h4 class="mb-3"><?= __('Step 1: Store Information') ?></h4>

                <!-- Store Name -->
                <div class="form-group">
                    <?= $this->Form->control('name', [
                        'label' => __('Store Name'),
                        'placeholder' => __('Enter the name of your store'),
                        'class' => 'form-control'
                    ]) ?>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <?= $this->Form->control('description', [
                        'label' => __('Store Description'),
                        'type' => 'textarea',
                        'placeholder' => __('Provide a brief description of your store'),
                        'class' => 'form-control'
                    ]) ?>
                </div>

                <!-- Slug field (conditionally displayed if not 'in_app') -->
                <?php if ($storeType !== 'in_app'): ?>
                    <div class="form-group">
                        <?= $this->Form->control('slug', [
                            'label' => __('Store Slug (used in URLs)'),
                            'placeholder' => __('Enter a unique slug for your store'),
                            'class' => 'form-control'
                        ]) ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Step 2: Logo and Primary Color -->
            <div id="step-2" class="form-step" style="display: none;">
                <h4 class="mb-3"><?= __('Step 2: Customize Your Store') ?></h4>

                <!-- Store Logo -->
                <?php if ($storeType !== 'in_app'): ?>
                    <div class="form-group">
                        <?= $this->Form->control('logo_url', [
                            'label' => __('Store Logo URL'),
                            'placeholder' => __('Enter the logo URL or upload an image'),
                            'class' => 'form-control'
                        ]) ?>
                    </div>

                    <!-- Primary Theme Color -->
                    <div class="form-group">
                        <?= $this->Form->control('primary_color', [
                            'label' => __('Primary Theme Color'),
                            'type' => 'color',
                            'class' => 'form-control'
                        ]) ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Step 3: Currency and Timezone -->
            <div id="step-3" class="form-step" style="display: none;">
                <h4 class="mb-3"><?= __('Step 3: Final Settings') ?></h4>

                <!-- Currency -->
                <div class="form-group">
                    <?= $this->Form->control('currency', [
                        'label' => __('Currency'),
                        'placeholder' => __('Enter the currency for your store'),
                        'class' => 'form-control'
                    ]) ?>
                </div>

                <!-- Timezone -->
                <div class="form-group">
                    <?= $this->Form->control('timezone', [
                        'label' => __('Timezone'),
                        'placeholder' => __('Select your store\'s timezone'),
                        'class' => 'form-control'
                    ]) ?>
                </div>
            </div>

            <!-- Step Navigation Buttons -->
            <div class="form-group text-right mt-4">
                <button type="button" class="btn btn-secondary" id="previous-step-btn" style="display: none;"><?= __('Previous') ?></button>
                <button type="button" class="btn btn-primary" id="next-step-btn"><?= __('Next') ?></button>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<!-- Add jQuery and custom JavaScript to handle step navigation -->
<?php $this->Html->scriptStart(['block' => true]); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function () {
    let currentStep = 1;
    const totalSteps = 3;
    
    // Function to show the correct step
    function showStep(step) {
        $('.form-step').hide(); // Hide all steps
        $('#step-' + step).show(); // Show the current step
    }

    // Initialize first step
    showStep(currentStep);
    
    // Handle the "Next" button click
    $('#next-step-btn').click(function () {
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
            $('#previous-step-btn').show(); // Show the "Previous" button when on step 2
            if (currentStep === totalSteps) {
                $('#next-step-btn').text('Submit'); // Change button text on last step
            }
        } else {
            $('#store-form').submit(); // Submit the form when on last step
        }
    });

    // Handle the "Previous" button click
    $('#previous-step-btn').click(function () {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
            $('#next-step-btn').text('Next'); // Reset the "Next" button text
            if (currentStep === 1) {
                $('#previous-step-btn').hide(); // Hide the "Previous" button on the first step
            }
        }
    });
});
</script>
<?php $this->Html->scriptEnd(); ?>
