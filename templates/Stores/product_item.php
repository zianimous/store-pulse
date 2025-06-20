<div class="col-6 col-md-4 col-lg-3 product-item">
    <div class="card product-card h-100">
        <div class="position-relative">
            <div class="product-img-container">
                <img src="<?= $this->Url->image('products/' . h($product->image)) ?>" 
                     alt="<?= h($product->name) ?>" 
                     class="product-img">
            </div>
            <div class="position-absolute top-0 end-0 p-2">
                <button class="btn btn-light btn-sm rounded-circle shadow-sm me-1">
                    <i class="far fa-eye"></i>
                </button>
                <button class="btn btn-light btn-sm rounded-circle shadow-sm">
                    <i class="far fa-heart"></i>
                </button>
            </div>
        </div>
        <div class="card-body">
            <h5 class="card-title"><?= h($product->name) ?></h5>
            <p class="card-text text-muted small" style="height: 40px; overflow: hidden;">
                <?= h($product->description) ?>
            </p>
            <div class="d-flex justify-content-between align-items-center">
                <p class="h5 mb-0 text-dark fw-bold">$<?= number_format($product->price, 2) ?></p>
                <a href="<?= $this->Url->build([
                    'controller' => 'Products',
                    'action' => 'view',
                    $product->id
                ]) ?>" class="btn btn-sm btn-indigo">
                    Add to Cart
                </a>
            </div>
        </div>
    </div>
</div>