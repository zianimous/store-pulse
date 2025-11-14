<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Store $store
 */
$storeType = $this->request->getQuery('type');
?>

<div class="container py-5">
    <style>
        :root {
            --color-primary: #4f46e5;
            --color-secondary: #4338ca;
            --color-surface: #ffffff;
            --color-on-surface: #1f2937;
            --color-on-primary: #ffffff;
            --color-button: var(--color-primary);
        }

        .wizard-card {
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .wizard-header {
            background: var(--color-primary);
            color: var(--color-on-primary);
            padding: 1.5rem;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: 0.5px;
        }

        .progress-container {
            display: flex;
            justify-content: space-between;
            margin: 2rem 0 2.5rem;
            position: relative;
        }

        .progress-line {
            position: absolute;
            top: 50%;
            left: 0;
            height: 4px;
            width: 100%;
            background-color: #e5e7eb;
            transform: translateY(-50%);
            z-index: 0;
        }

        .progress-line::after {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            height: 100%;
            width: var(--progress-width, 0%);
            background-color: var(--color-primary);
            border-radius: 2px;
            transition: width 0.4s ease;
        }

        .progress-step {
            position: relative;
            z-index: 1;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #e5e7eb;
            color: #6b7280;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .progress-step.active {
            background-color: var(--color-primary);
            color: #fff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.15);
        }

        .form-step {
            display: none;
        }

        .form-step.active {
            display: block;
        }

        .theme-preview {
            border-radius: 12px;
            overflow: hidden;
            background: var(--color-surface);
            color: var(--color-on-surface);
            border: 1px solid #e5e7eb;
            transition: all 0.3s ease;
        }

        .theme-preview .preview-navbar {
            background: var(--color-primary);
            color: var(--color-on-primary);
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .preview-title {
            font-weight: 700;
            margin: 0;
        }

        .btn-primary {
            background: var(--color-button);
            border: none;
            padding: 0.65rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-primary:hover {
            opacity: 0.9;
        }

        .btn-secondary {
            background: #e5e7eb;
            border: none;
            color: #1f2937;
            padding: 0.65rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
        }

        .small-help {
            font-size: 0.875rem;
            color: #6b7280;
        }
    </style>

    <div class="card wizard-card">
        <div class="wizard-header"><?= __('Create Your Store') ?></div>
        <div class="card-body p-5">
            <!-- Progress bar -->
            <div class="progress-container">
                <div class="progress-line"></div>
                <div class="progress-step active" data-step="1">1</div>
                <div class="progress-step" data-step="2">2</div>
                <div class="progress-step" data-step="3">3</div>
            </div>

            <?= $this->Form->create($store, ['id' => 'store-form', 'type' => 'file']) ?>

            <!-- Step 1 -->
            <div id="step-1" class="form-step active">
                <h4 class="mb-4"><?= __('Step 1: Store Information') ?></h4>
                <?= $this->Form->control('name', [
                    'label' => __('Store Name'),
                    'placeholder' => __('Enter your store name'),
                    'class' => 'form-control mb-3'
                ]) ?>

                <?= $this->Form->control('description', [
                    'label' => __('Description'),
                    'type' => 'textarea',
                    'placeholder' => __('Describe your store'),
                    'class' => 'form-control mb-3'
                ]) ?>

                <?php if ($storeType !== 'in_app'): ?>
                    <?= $this->Form->control('slug', [
                        'label' => __('Store Slug'),
                        'placeholder' => __('Unique slug for URL'),
                        'class' => 'form-control mb-3'
                    ]) ?>
                <?php endif; ?>
            </div>

            <!-- Step 2 -->
            <div id="step-2" class="form-step">
                <h4 class="mb-4"><?= __('Step 2: Customize Your Store') ?></h4>
                <div class="theme-preview mb-4">
                    <div class="preview-navbar">
                        <h5 class="preview-title mb-0"><?= __('Your Brand') ?></h5>
                        <div class="preview-actions">
                            <span class="badge bg-secondary me-2"><?= __('Badge') ?></span>
                            <button type="button" class="btn btn-sm btn-primary"><?= __('Button') ?></button>
                        </div>
                    </div>
                    <div class="p-3 small-help"><?= __('Live preview updates as you change colors below.') ?></div>
                </div>

                <?php if ($storeType !== 'in_app'): ?>
                    <?= $this->Form->control('logo', [
                        'label' => __('Store Logo'),
                        'type' => 'file',
                        'class' => 'form-control mb-3'
                    ]) ?>

                    <?= $this->Form->control('cover', [
                        'label' => __('Store Cover'),
                        'type' => 'file',
                        'class' => 'form-control mb-3'
                    ]) ?>

                    <?= $this->Form->control('store_settings.theme', [
                        'label' => __('Theme Preset'),
                        'type' => 'select',
                        'options' => ['default' => 'Default', 'minimal' => 'Minimal', 'bold' => 'Bold'],
                        'empty' => __('Select a Theme'),
                        'class' => 'form-select mb-3',
                        'id' => 'theme-preset'
                    ]) ?>

                    <?= $this->Form->control('store_settings.theme_primary_color', [
                        'label' => __('Primary Color'),
                        'type' => 'color',
                        'class' => 'form-control form-control-color mb-3',
                        'id' => 'theme-primary'
                    ]) ?>

                    <?= $this->Form->control('store_settings.theme_secondary_color', [
                        'label' => __('Secondary Color'),
                        'type' => 'color',
                        'class' => 'form-control form-control-color mb-3',
                        'id' => 'theme-secondary'
                    ]) ?>

                    <?= $this->Form->control('store_settings.theme_background_color', [
                        'label' => __('Background Color'),
                        'type' => 'color',
                        'class' => 'form-control form-control-color mb-3',
                        'id' => 'theme-background'
                    ]) ?>

                    <?= $this->Form->control('store_settings.theme_text_color', [
                        'label' => __('Text Color'),
                        'type' => 'color',
                        'class' => 'form-control form-control-color mb-3',
                        'id' => 'theme-text'
                    ]) ?>

                    <?= $this->Form->control('store_settings.theme_button_color', [
                        'label' => __('Button Color'),
                        'type' => 'color',
                        'class' => 'form-control form-control-color mb-3',
                        'id' => 'theme-button'
                    ]) ?>
                <?php endif; ?>
            </div>

            <!-- Step 3 -->
            <div id="step-3" class="form-step">
                <h4 class="mb-4"><?= __('Step 3: Final Settings') ?></h4>
                <?= $this->Form->control('currency', [
                    'label' => __('Currency'),
                    'class' => 'form-control mb-3'
                ]) ?>
                <?= $this->Form->control('timezone', [
                    'label' => __('Timezone'),
                    'class' => 'form-control mb-3'
                ]) ?>
            </div>

            <!-- Navigation -->
            <div class="d-flex justify-content-between mt-4">
                <button type="button" class="btn btn-secondary" id="previous-step-btn" style="display: none;"><?= __('Previous') ?></button>
                <button type="button" class="btn btn-primary" id="next-step-btn"><?= __('Next') ?></button>
            </div>

            <?= $this->Form->end() ?>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(function () {
    let currentStep = 1;
    const totalSteps = 3;

    const showStep = (step) => {
        $('.form-step').removeClass('active');
        $('#step-' + step).addClass('active');

        // Update progress
        $('.progress-step').removeClass('active').each(function (index) {
            if (index + 1 <= step) $(this).addClass('active');
        });
        $('.progress-line').css('--progress-width', ((step - 1) / (totalSteps - 1)) * 100 + '%');
    };

    showStep(currentStep);

    $('#next-step-btn').click(() => {
        if (currentStep < totalSteps) {
            currentStep++;
            showStep(currentStep);
            $('#previous-step-btn').show();
            if (currentStep === totalSteps) $('#next-step-btn').text('Submit');
        } else $('#store-form').submit();
    });

    $('#previous-step-btn').click(() => {
        if (currentStep > 1) {
            currentStep--;
            showStep(currentStep);
            $('#next-step-btn').text('Next');
            if (currentStep === 1) $('#previous-step-btn').hide();
        }
    });

    // Live theme preview
    function setVar(name, value) {
        document.documentElement.style.setProperty(name, value);
    }

    function hexToRgb(hex) {
        const h = hex.replace('#','');
        return {
            r: parseInt(h.substring(0,2),16),
            g: parseInt(h.substring(2,4),16),
            b: parseInt(h.substring(4,6),16)
        };
    }

    function bestOnColor(hex) {
        const {r,g,b} = hexToRgb(hex);
        const brightness = (r*299 + g*587 + b*114)/1000;
        return brightness > 140 ? '#000' : '#fff';
    }

    function updatePreview() {
        const p = $('#theme-primary').val() || '#4f46e5';
        const s = $('#theme-secondary').val() || '#4338ca';
        const bg = $('#theme-background').val() || '#fff';
        const t = $('#theme-text').val() || '#1f2937';
        const b = $('#theme-button').val() || p;
        setVar('--color-primary', p);
        setVar('--color-secondary', s);
        setVar('--color-surface', bg);
        setVar('--color-on-surface', t);
        setVar('--color-button', b);
        setVar('--color-on-primary', bestOnColor(p));
    }

    $('#theme-preset').on('change', function() {
        const preset = $(this).val();
        const presets = {
            minimal: {p:'#2563eb', s:'#1d4ed8', bg:'#fff', t:'#111827', b:'#2563eb'},
            bold: {p:'#ef4444', s:'#b91c1c', bg:'#0f172a', t:'#e5e7eb', b:'#ef4444'},
            default: {p:'#4f46e5', s:'#4338ca', bg:'#fff', t:'#1f2937', b:'#4f46e5'}
        };
        if (preset in presets) {
            const theme = presets[preset];
            $('#theme-primary').val(theme.p);
            $('#theme-secondary').val(theme.s);
            $('#theme-background').val(theme.bg);
            $('#theme-text').val(theme.t);
            $('#theme-button').val(theme.b);
        }
        updatePreview();
    });

    $(document).on('input change', '#theme-primary,#theme-secondary,#theme-background,#theme-text,#theme-button', updatePreview);
    updatePreview();
});
</script>
