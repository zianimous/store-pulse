<div class="container my-5">
    <h2 class="text-center mb-4"><?= __('Choose Your Store Type') ?></h2>

    <?= $this->Form->create(null) ?>
    <div class="row justify-content-center g-4">

        <!-- In-App Store Card -->
        <div class="col-md-5">
            <button type="submit" name="type" value="in_app" class="btn w-100 p-0 border-0 bg-transparent">
                <div class="card shadow-sm h-100 border-0 hover-shadow">
                    <div class="card-body text-center p-4">
                        <?= $this->Html->image('store/in-app-store.svg', ['alt' => __('In App Store'), 'class' => 'mb-3', 'style' => 'height: 150px;']) ?>
                        <h4 class="card-title"><?= __('In-App Store Management') ?></h4>
                        <p class="card-text text-muted"><?= __('Manage your business inside the app without an online storefront.') ?></p>
                    </div>
                </div>
            </button>
        </div>

        <!-- E-commerce Store Card -->
        <div class="col-md-5">
            <button type="submit" name="type" value="ecommerce" class="btn w-100 p-0 border-0 bg-transparent">
                <div class="card shadow-sm h-100 border-0 hover-shadow">
                    <div class="card-body text-center p-4">
                        <?= $this->Html->image('store/online-store.svg', ['alt' => __('E-commerce Store'), 'class' => 'mb-3', 'style' => 'height: 150px;']) ?>
                        <h4 class="card-title"><?= __('E-Commerce Store') ?></h4>
                        <p class="card-text text-muted"><?= __('Sell your products online and manage your shop from anywhere.') ?></p>
                    </div>
                </div>
            </button>
        </div>

    </div>
    <?= $this->Form->end() ?>
</div>

<style>
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 0.75rem 1.5rem rgba(0,0,0,0.2) !important;
        transition: all 0.3s ease;
    }
</style>
