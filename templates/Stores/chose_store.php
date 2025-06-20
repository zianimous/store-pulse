<div class="container mt-5">
    <h2 class="text-center mb-4"><?= __('Choose Your Store') ?></h2>

    <div class="row">
        <?php foreach ($stores as $store): ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow rounded-4">
                    <?php if (!empty($store->logo_url)): ?>
                        <img src="<?= h($store->logo_url) ?>" class="card-img-top p-3 rounded-4" alt="<?= h($store->name) ?>" style="height: 150px; object-fit: contain;">
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= h($store->name) ?></h5>
                        <p class="card-text text-muted"><?= h($store->description) ?></p>
                        <div class="mt-auto">
                            <?= $this->Html->link(__('Enter Store'), 
                                ['action' => 'switchStore', $store->id], 
                                ['class' => 'btn btn-primary w-100']) 
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</div>
