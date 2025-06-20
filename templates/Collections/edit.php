<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Collection $collection
 * @var \Cake\Collection\CollectionInterface|string[] $stores
 * @var \App\Model\Entity\Store $currentStore
 */
?>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Edit Collection') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($collection, ['type' => 'file']) ?>
        <input type="hidden" name="store_id" value="<?= $currentStore->id ?>">
        
        <div class="row">
            <div class="col-sm-12">
                <?= $this->Form->control('title', [
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-sm-12 mb-2">
                <?php if (!empty($collection->banner)): ?>
                    <label><?= __('Current Banner') ?></label><br>
                    <img src="<?= $this->Url->image('collections/' . $collection->banner, ['fullBase' => true]) ?>" 
                        alt="Banner" class="img-fluid rounded mb-2" style="max-height: 200px;">
                <?php endif; ?>
            </div>
            <div class="col-sm-12">
                <?= $this->Form->control('banner', [
                    'type' => 'file',
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
        </div>

        
        <div class="row">
            <div class="col-sm-12">
                <?= $this->Form->control('description', [
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
        </div>
        
        <div class="row">
            <div class="col-sm-12">
                <?= $this->Form->control('is_active', [
                    'class' => 'form-control bg-light border-0 small'
                ]) ?>
            </div>
        </div><br>

        <hr>
        <h6 class="font-weight-bold text-primary"><?= __('Linked Products') ?></h6>

        <div class="table-responsive">
            <table class="table table-bordered" id="linked-products-table">
                <thead>
                    <tr>
                        <th><?= __('Title') ?></th>
                        <th><?= __('Added') ?></th>
                        <th><?= __('Action') ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($collectionProducts)):?>
                        <?php foreach ($collectionProducts as $collectionProduct): ?>
                            <tr data-product-id="<?= $collectionProduct->product_id ?>">
                                <td><?= h($collectionProduct->product->name) ?></td>
                                <td><?= h($collectionProduct->created) ?></td>
                                <td>
                                    <input type="hidden" name="existing_products[]" value="<?= $collectionProduct->product_id ?>">
                                    <button type="button" class="btn btn-danger btn-sm remove-product-btn">
                                        <i class="fas fa-trash-alt"></i> <?= __('Remove') ?>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="2"><?= __('No products linked to this collection.') ?></td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Add More Button -->
        <div class="mb-3">
            <button type="button" class="btn btn-primary" id="add-product-btn">
                <i class="fas fa-plus"></i> <?= __('Add More Products') ?>
            </button>
        </div>

        
        <div class="row">
            <div class="col-sm-12">
                <button id="submit-info" type="submit" value="submit" class="btn btn-success btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-check"></i>
                    </span>
                    <span class="text"><?= __('Save') ?></span>
                </button>
                <a id="cancel-info" type="link" href="<?= $this->Url->build(['action' => 'index']) ?>" class="btn btn-danger btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-times"></i>
                    </span>
                    <span class="text"><?= __('Cancel') ?></span>
                </a>
            </div>
        </div>
        <?= $this->Form->end() ?>
    </div>
</div>
<?php $this->Html->scriptStart(['block' => true]); ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Remove product from table
    document.querySelectorAll('.remove-product-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const row = this.closest('tr');
            if (row) row.remove();
        });
    });

    // Handle Add Product (simple prompt for demo, should use modal or select2 in production)
    document.getElementById('add-product-btn').addEventListener('click', function () {
        const productId = prompt("Enter Product ID to add:");
        const productTitle = prompt("Enter Product Title:");
        if (productId && productTitle) {
            const table = document.getElementById('linked-products-table').querySelector('tbody');
            const row = document.createElement('tr');
            row.setAttribute('data-product-id', productId);
            row.innerHTML = `
                <td>${productTitle}</td>
                <td>
                    <input type="hidden" name="new_products[]" value="${productId}">
                    <button type="button" class="btn btn-danger btn-sm remove-product-btn">
                        <i class="fas fa-trash-alt"></i> Remove
                    </button>
                </td>
            `;
            table.appendChild(row);

            // Attach remove handler to new button
            row.querySelector('.remove-product-btn').addEventListener('click', function () {
                row.remove();
            });
        }
    });
});
</script>
<?php $this->Html->scriptEnd(); ?>
