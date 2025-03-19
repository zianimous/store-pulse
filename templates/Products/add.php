<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Product $product
 * @var \Cake\Collection\CollectionInterface|string[] $suppliers
 * @var \Cake\Collection\CollectionInterface|string[] $orders
 */
// dd($this->request->getParam('_locale'));
?>
<style>
    /* Style for the modal */
.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgb(0, 0, 0);
    background-color: rgba(0, 0, 0, 0.4);
    padding-top: 60px;
}

.modal-content {
    position: relative;
    background-color: #fefefe;
    margin: 5% auto;
    padding: 20px;
    border: 1px solid #888;
    width: 80%;
}

.close {
    position: absolute;
    right: 20px;
    top: 0;
    font-size: 30px;
    font-weight: bold;
    color: #aaa;
    cursor: pointer;
}

</style>
<div class="card shadow mb-4 col-md-12">
    <div class="card-header py-3">
        <h6 class="m-0 font-weight-bold text-primary"><?= __('Add Product') ?></h6>
    </div>
    <div class="card-body">
        <?= $this->Form->create($product, ['type' => 'file']) ?>
        <div class="row">
            <div class="col"><?= $this->Form->control('name', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col"><?= $this->Form->control('quantity', ['class' => 'form-control bg-light border-0 small']); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('price', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col"><?= $this->Form->control('last_buy_price', ['class' => 'form-control bg-light border-0 small']); ?></div>
        </div>
        <div class="row">
            <div class="col-md-6"><?= $this->Form->control('brand_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $brands, 'empty' => true]); ?></div>
            <div class="col-md-6"><?= $this->Form->control('model_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $models, 'empty' => true]); ?></div>
        </div>
        <div class="row">
            <div class="col"><?= $this->Form->control('supplier_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $suppliers, 'empty' => true]); ?></div>
            <div class="col"><?= $this->Form->control('category_id', ['class' => 'form-control bg-light border-0 small select-2', 'options' => $categories, 'empty' => true]); ?></div>
        </div>
        <div class="row">
            <div class="col-sm-6"><?= $this->Form->control('description', ['class' => 'form-control bg-light border-0 small']); ?></div>
            <div class="col-sm-6">
                <?= $this->Form->control('picture', [
                    'type' => 'file',
                    'class' => 'bg-light border-0 small form-control form-control-lg',
                    'label' => __('Picture')
                ]) ?>
            </div>
        </div><br>
        <div class="row">
            <div class="col-sm-12">
                <button id="submit-info" type="submit" href="" class="btn btn-success btn-icon-split">
                    <span class="icon text-white-50">
                        <i class="fas fa-check"></i>
                    </span>
                    <span class="text"><?= __('Submit') ?></span>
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
<!-- Include jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
    $(document).ready(function () {
        $('#model-id').change(function (e) { 
            e.preventDefault();
            let modelId = $('#model-id').val();
            $.ajax({
                type: "post",
                url: "<?php echo $this->Url->build(['controller' => 'ProductModels', 'action' => 'getBrandAndCategoryIdAjax']); ?>",
                data: {
                    modelId: modelId
                },
                headers: {
                    'X-CSRF-Token': '<?= $this->request->getAttribute('csrfToken') ?>'
                },
                dataType: "json",
                success: function (response) {
                    if (response.data) {
                        console.log(response.data.categoryId);
                        $('#brand-id').val(response.data.brandId).trigger('change');
                        $('#category-id').val(response.data.categoryId).trigger('change');
                    }
                },
                error: function (error) {
                    // Handle the error response here
                }
            });
            
        });
    });

</script>

