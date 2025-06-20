
    <!-- Store Hero Section -->
    <?php $collection = $store->collections[0] ?? null;?>

    <?php if ($collection): ?>
        <section class="banner-section position-relative mt-5">
            <?= $this->Html->image(
                'collections/'. $collection->banner,
                [
                    'class' => 'banner-image w-100',
                    'style' => 'object-fit: cover;'
                ]
            ) ?>
            <div class="banner-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center">
                
                <div class="container text-center text-white">
                    <?php if (!$collection->banner_has_full_info) {?>
                    <h1 class="display-4 fw-bold"><?= h($collection->title) ?></h1>
                    <p class="lead"><?= h($collection->description) ?></p>
                    <?php }?>
                    <a href="#products" class="btn btn-light btn-lg mt-3">Shop Collection</a>
                </div>
                
            </div>
        </section>
    <?php endif; ?>


    <!-- Best Deals Carousel -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0"><i class="fas fa-fire text-danger me-2"></i> Best Deals</h2>
                <a href="#" class="text-decoration-none">View All Deals <i class="fas fa-arrow-right ms-1"></i></a>
            </div>

            <div id="bestDealsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                <div class="carousel-inner">
                    <?php
                    $bestDeals = array_slice($store->products, 0, 12);
                    $chunks = array_chunk($bestDeals, 4);

                    foreach ($chunks as $index => $group): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <div class="row g-4">
                                <?php foreach ($group as $deal): ?>
                                    <div class="col-md-3">
                                        <div class="card product-card h-100">
                                            <div class="product-img-container">
                                                <?= $this->Html->image("products/$deal->picture", [
                                                    'class' => 'product-img',
                                                    'fullBase' => true
                                                ]); ?>
                                            </div>
                                            <div class="card-body">
                                                <h5 class="card-title"><?= h($deal->name) ?></h5>
                                                <p class="card-text text-muted small" style="height: 40px; overflow: hidden;"><?= h($deal->description) ?></p>
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <p class="h5 mb-0 text-dark fw-bold">$<?= number_format($deal->price, 2) ?></p>
                                                    <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $deal->id]) ?>" 
                                                       class="btn btn-sm btn-indigo">
                                                        View Deal
                                                    </a>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-light">
                                                <div class="d-flex align-items-center">
                                                    <div class="text-warning small">
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star"></i>
                                                        <i class="fas fa-star-half-alt"></i>
                                                    </div>
                                                    <small class="text-muted ms-2">4.8 (120)</small>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button class="carousel-control-prev" type="button" data-bs-target="#bestDealsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#bestDealsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <?php if (!empty($store->product_categories)) {?>
    <section class="py-5 bg-light">
        <div class="container">
            <h2 class="text-center fw-bold mb-5"><?= __('Shop by Category')?></h2>
            <div class="row g-4">
                <?php foreach ($store->product_categories as $category): ?>
                    <div class="col-6 col-md-4 col-lg-3">
                        <a href="#" class="text-decoration-none text-dark">
                            <div class="category-card p-4 bg-white h-100">
                                <div class="category-icon">
                                    <i class="fas <?= $category['icon'] ?>"></i>
                                </div>
                                <h5 class="mb-0"><?= $category['name'] ?></h5>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php }?>

    <!-- All Products Section -->
<section id="products" class="py-5 bg-white">
    <div class="container">
        <!-- Products Header with Sorting/Filtering -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
            <h2 class="fw-bold mb-3 mb-md-0">All Products</h2>
            <div class="d-flex flex-column flex-sm-row gap-2">
                <select id="sort-products" class="form-select form-select-sm" style="width: 180px;">
                    <option value="featured">Sort by: Featured</option>
                    <option value="price_asc">Price: Low to High</option>
                    <option value="price_desc">Price: High to Low</option>
                    <option value="newest">Newest Arrivals</option>
                </select>
                <select id="filter-category" class="form-select form-select-sm" style="width: 180px;">
                    <option value="">All Categories</option>
                    <?php foreach ($store->product_categories as $category): ?>
                        <option value="<?= h($category->id) ?>"><?= h($category->name) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-4" id="products-container">
            <?php foreach ($initialProducts as $product): ?>
                <div class="col-6 col-md-4 col-lg-3 product-item">
                    <div class="card product-card h-100">
                        <div class="position-relative">
                            <div class="product-img-container ratio ratio-1x1">
                                <img src="<?= $this->Url->image('products/' . h($product->image)) ?>" 
                                     alt="<?= h($product->name) ?>" 
                                     class="product-img img-fluid object-fit-cover">
                            </div>
                            <div class="position-absolute top-0 end-0 p-2">
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm me-1 quick-view" 
                                        data-product-id="<?= h($product->id) ?>">
                                    <i class="far fa-eye"></i>
                                </button>
                                <button class="btn btn-light btn-sm rounded-circle shadow-sm wishlist-toggle" 
                                        data-product-id="<?= h($product->id) ?>">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title mb-2"><?= h($product->name) ?></h5>
                            <p class="card-text text-muted small mb-3 flex-grow-1" style="min-height: 40px;">
                                <?= h($product->short_description) ?>
                            </p>
                            <div class="d-flex justify-content-between align-items-center mt-auto">
                                <p class="h5 mb-0 text-dark fw-bold">$<?= number_format($product->price, 2) ?></p>
                                <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $product->id]) ?>" 
                                   class="btn btn-sm btn-indigo add-to-cart">
                                    Add to Cart
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Load More Button (Conditional) -->
        <?php if ($totalProducts > count($initialProducts)): ?>
            <div class="text-center mt-5">
                <button id="load-more-btn" class="btn btn-outline-indigo px-4"
                        data-offset="<?= count($initialProducts) ?>"
                        data-limit="20"
                        data-total="<?= $totalProducts ?>">
                    <i class="fas fa-sync-alt me-2"></i> Load More Products
                </button>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php $this->Html->scriptStart(['block' => true]); ?>
document.addEventListener('DOMContentLoaded', function() {
    // Load More Products Functionality
    const loadMoreBtn = document.getElementById('load-more-btn');
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', async function() {
            const btn = this;
            const originalText = btn.innerHTML;
            
            // Show loading state
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Loading...';
            
            try {
                const offset = parseInt(btn.dataset.offset);
                const limit = parseInt(btn.dataset.limit);
                const total = parseInt(btn.dataset.total);
                
                // Fetch more products via AJAX
                const response = await fetch('<?= $this->Url->build(['controller' => 'Stores', 'action' => 'loadMoreProducts']) ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': document.querySelector('meta[name="csrfToken"]').content
                    },
                    body: JSON.stringify({ offset, limit })
                });
                
                const data = await response.json();
                
                if (data.success && data.html) {
                    // Append new products
                    document.getElementById('products-container').insertAdjacentHTML('beforeend', data.html);
                    
                    // Update offset
                    const newOffset = offset + data.count;
                    btn.dataset.offset = newOffset;
                    
                    // Hide button if all products are loaded
                    if (newOffset >= total) {
                        btn.style.display = 'none';
                    }
                }
            } catch (error) {
                console.error('Error loading more products:', error);
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        });
    }

    // Sorting functionality
    const sortSelect = document.getElementById('sort-products');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            // Implement your sorting logic here
            console.log('Sort by:', this.value);
            // You would typically make an AJAX call to reload sorted products
        });
    }

    // Category filtering
    const filterSelect = document.getElementById('filter-category');
    if (filterSelect) {
        filterSelect.addEventListener('change', function() {
            // Implement your filtering logic here
            console.log('Filter by category:', this.value);
            // You would typically make an AJAX call to reload filtered products
        });
    }

    // Quick view button handler
    document.querySelectorAll('.quick-view').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            // Implement quick view modal functionality
            console.log('Quick view product:', productId);
        });
    });

    // Wishlist button handler
    document.querySelectorAll('.wishlist-toggle').forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.productId;
            // Implement wishlist functionality
            console.log('Toggle wishlist for product:', productId);
            this.querySelector('i').classList.toggle('far');
            this.querySelector('i').classList.toggle('fas');
        });
    });
});
<?php $this->Html->scriptEnd(); ?>

    <!-- Newsletter Section -->
    <section class="newsletter-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center">
                    <h2 class="fw-bold mb-3">Stay Updated</h2>
                    <p class="lead mb-4 opacity-75">Subscribe to our newsletter for the latest products and exclusive deals.</p>
                    <div class="row justify-content-center">
                        <div class="col-md-8">
                            <div class="input-group">
                                <input type="email" class="form-control form-control-lg" placeholder="Your email address">
                                <button class="btn btn-dark btn-lg px-4" type="button">Subscribe</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">About Us</h5>
                    <p class="opacity-75"><?= h($store->description) ?></p>
                    <div class="mt-3">
                        <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">Home</a></li>
                        <li class="mb-2"><a href="#">Products</a></li>
                        <li class="mb-2"><a href="#">About</a></li>
                        <li class="mb-2"><a href="#">Contact</a></li>
                        <li class="mb-2"><a href="#">Blog</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 col-md-4">
                    <h5 class="fw-bold mb-3">Customer Service</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="#">FAQ</a></li>
                        <li class="mb-2"><a href="#">Shipping Policy</a></li>
                        <li class="mb-2"><a href="#">Returns & Refunds</a></li>
                        <li class="mb-2"><a href="#">Privacy Policy</a></li>
                        <li class="mb-2"><a href="#">Terms of Service</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-md-4">
                    <h5 class="fw-bold mb-3">Contact Us</h5>
                    <ul class="list-unstyled opacity-75">
                        <li class="mb-2"><i class="fas fa-envelope me-2"></i> info@<?= strtolower(str_replace(' ', '', h($store->name))) ?>.com</li>
                        <li class="mb-2"><i class="fas fa-phone me-2"></i> (123) 456-7890</li>
                        <li class="mb-2"><i class="fas fa-map-marker-alt me-2"></i> 123 Store St, City, Country</li>
                    </ul>
                    <div class="mt-4">
                        <h6 class="fw-bold mb-3">Payment Methods</h6>
                        <div>
                            <i class="fab fa-cc-visa fa-2x me-2"></i>
                            <i class="fab fa-cc-mastercard fa-2x me-2"></i>
                            <i class="fab fa-cc-paypal fa-2x me-2"></i>
                            <i class="fab fa-cc-apple-pay fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4 opacity-10">
            <div class="text-center opacity-75">
                <p class="mb-0">© <?= date('Y') ?> <?= h($store->name) ?>. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    
<style>

    .banner-overlay {
    background-color: rgba(0, 0, 0, 0.4); /* Semi-transparent black overlay */
}

.banner-image {
    z-index: 1; /* Ensure image stays behind content */
}

.banner-overlay {
    z-index: 2; /* Ensure content stays above image */
}
</style>