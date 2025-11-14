<!-- Store Hero Section -->
<?php
$collection = $store->collections[0] ?? null;
$bannerPath = 'collections/' . ($collection->banner ?? 'default-banner.jpg');
$heroTitle = $collection && !$collection->banner_has_full_info ? $collection->title : $store->name;
$heroDescription = $collection && !$collection->banner_has_full_info
    ? $collection->description
    : ($store->description ?: 'Discover our best collections and deals today!');
?>
<div class="w-full">
    <section class="banner-section position-relative mt-5 mx-5">
        <?= $this->Html->image(
            $bannerPath,
            ['class' => 'banner-image w-100', 'style' => 'object-fit: cover; height: 480px;']
        ) ?>

        <div class="banner-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center text-center text-white px-3">
            <div class="container" data-aos="fade-up">
                <?php if ($collection && !$collection->banner_has_full_info): ?>
                    <h1 class="display-4 fw-bold mb-3"><?= h($collection->title) ?></h1>
                    <p class="lead mb-4"><?= h($collection->description) ?></p>
                <?php else: ?>
                    <!-- Default banner info -->
                    <h1 class="display-4 fw-bold mb-3"><?= h($store->name) ?></h1>
                    <p class="lead mb-4"><?= h($store->description ?: 'Discover our best collections and deals today!') ?></p>
                <?php endif; ?>
                <a href="#products" class="btn btn-light btn-lg shadow-sm">Shop Collection</a>
            </div>
        </div>
    </section>

    <!-- Best Deals Carousel -->
    <section class="py-5 bg-light mx-20">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold mb-0 text-dark"><i class="bi bi-fire text-danger me-2"></i> Best Deals</h2>
                <a href="#" class="text-decoration-none fw-semibold text-primary">View All Deals <i class="bi bi-arrow-right ms-1"></i></a>
            </div>

            <div id="bestDealsCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="6000">
                <div class="carousel-inner">
                    <?php
                    $bestDeals = array_slice($store->products, 0, 12);
                    $chunks = array_chunk($bestDeals, 4);
                    foreach ($chunks as $index => $group): ?>
                        <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
                            <div class="row g-4">
                                <?php foreach ($group as $deal): ?>
                                    <div class="col-12 col-sm-6 col-lg-3">
                                        <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-scale position-relative">
                                            <div class="ratio ratio-1x1 bg-white d-flex align-items-center justify-content-center">
                                                <?= $this->Html->image("products/{$deal->picture}", [
                                                    'class' => 'img-fluid rounded-top',
                                                    'alt' => h($deal->name),
                                                    'style' => 'object-fit: cover; width: 100%; height: 100%;'
                                                ]) ?>
                                            </div>
                                            <div class="card-body d-flex flex-column justify-content-between">
                                                <div>
                                                    <h6 class="card-title fw-semibold mb-1 text-dark"><?= h($deal->name) ?></h6>
                                                    <p class="text-muted small mb-3"><?= $this->Text->truncate($deal->description ?? '', 50) ?></p>
                                                </div>
                                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                                    <span class="fw-bold text-success h6 mb-0">$<?= number_format($deal->price, 2) ?></span>
                                                    <a href="<?= $this->Url->build(['controller' => 'Products', 'action' => 'view', $deal->id]) ?>"
                                                        class="btn btn-sm btn-outline-primary rounded-pill px-3">View</a>
                                                </div>
                                            </div>
                                            <div class="card-footer bg-white border-0 small text-muted d-flex align-items-center gap-1">
                                                <i class="bi bi-star-fill text-warning"></i> 4.8 (120)
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#bestDealsCarousel" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon bg-dark rounded-circle p-3"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#bestDealsCarousel" data-bs-slide="next">
                    <span class="carousel-control-next-icon bg-dark rounded-circle p-3"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <?php if (!empty($store->product_categories)): ?>
        <section class="py-5 bg-light">
            <div class="container">
                <h2 class="text-center fw-bold mb-5">Shop by Category</h2>
                <div class="row g-4">
                    <?php foreach ($store->product_categories as $category): ?>
                        <div class="col-6 col-md-4 col-lg-3">
                            <a href="#" class="text-decoration-none text-dark">
                                <div class="category-card p-4 bg-white text-center shadow-sm rounded-3 h-100 hover-lift">
                                    <div class="category-icon display-5 mb-3 text-indigo">
                                        <i class="fas <?= $category['icon'] ?>"></i>
                                    </div>
                                    <h5 class="fw-semibold"><?= h($category['name']) ?></h5>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- All Products Section -->
    <section id="products" class="py-5 bg-light">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4">
                <h2 class="fw-bold mb-3 mb-md-0 text-dark">All Products</h2>
                <div class="d-flex flex-wrap gap-2">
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

            <div class="row g-4" id="products-container">
                <?php foreach ($initialProducts as $product): ?>
                    <div class="col-6 col-sm-6 col-md-4 col-lg-3 product-item">
                        <div class="card product-card h-100 border-0 shadow-sm rounded-4 overflow-hidden hover-lift position-relative">
                            <div class="ratio ratio-1x1 bg-white d-flex align-items-center justify-content-center">
                                <img src="<?= $this->Url->image('products/' . h($product->picture)) ?>"
                                    alt="<?= h($product->name) ?>"
                                    class="img-fluid rounded-top" style="object-fit: cover; width: 100%; height: 100%;">
                            </div>
                            <div class="position-absolute top-0 end-0 p-2 d-flex flex-column gap-1">
                                <button class="btn btn-white btn-sm rounded-circle shadow-sm quick-view" data-product-id="<?= h($product->id) ?>"><i class="far fa-eye"></i></button>
                                <button class="btn btn-white btn-sm rounded-circle shadow-sm wishlist-toggle" data-product-id="<?= h($product->id) ?>"><i class="far fa-heart"></i></button>
                            </div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title fw-semibold mb-2 text-dark"><?= h($product->name) ?></h5>
                                <p class="card-text text-muted small mb-3 flex-grow-1"><?= $this->Text->truncate($product->description ?? '', 70) ?></p>
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <span class="fw-bold text-success h6 mb-0">$<?= number_format($product->price, 2) ?></span>
                                    <button
                                        class="btn btn-sm btn-indigo add-to-cart-btn"
                                        data-product-id="<?= h($product->id) ?>"
                                        data-store-id="<?= h($currentStore->id) ?>">
                                        <i class="fas fa-cart-plus me-1"></i> Add to Cart
                                    </button>
                                </div>
                            </div>
                            <div class="card-footer bg-white border-0 small text-muted d-flex align-items-center gap-1"><i class="bi bi-star-fill text-warning"></i> 4.8 (120)</div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

            <?php if ($totalProducts > count($initialProducts)): ?>
                <div class="text-center mt-5">
                    <button id="load-more-btn" class="btn btn-outline-primary px-4"
                        data-offset="<?= count($initialProducts) ?>" data-limit="20" data-total="<?= $totalProducts ?>">
                        <i class="bi bi-arrow-repeat me-2"></i> Load More Products
                    </button>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- Contact Store Owner -->
    <!-- Contact Store Owner -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="text-center mb-4">
                        <button id="show-contact-form" class="btn btn-lg btn-primary rounded-pill px-4 shadow-sm">
                            <i class="bi bi-envelope-fill me-2"></i> Contact Store Owner
                        </button>
                    </div>

                    <div id="contact-form-container" class="card shadow-sm border-0 rounded-4 p-4 d-none animate__animated">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="fw-bold mb-0"><?= __('Contact the Store') ?></h3>
                            <button type="button" id="hide-contact-form" class="btn-close"></button>
                        </div>
                        <p class="text-muted mb-4"><?= __('Send a message to the store owner. You can write as a guest; please include your email so they can reply.') ?></p>
                        <form id="store-contact-form">
                            <input type="hidden" name="store_id" value="<?= h($store->id) ?>">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label"><?= __('Your name (optional)') ?></label>
                                    <input type="text" name="name" class="form-control rounded-pill px-3" placeholder="<?= __('John Doe') ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label"><?= __('Your email') ?> <span class="text-danger">*</span></label>
                                    <input type="email" name="email" class="form-control rounded-pill px-3" placeholder="you@example.com" required>
                                </div>
                                <div class="col-12">
                                    <label class="form-label"><?= __('Subject (optional)') ?></label>
                                    <input type="text" name="subject" class="form-control rounded-pill px-3" placeholder="<?= __('How can we help?') ?>">
                                </div>
                                <div class="col-12">
                                    <label class="form-label"><?= __('Message') ?> <span class="text-danger">*</span></label>
                                    <textarea name="message" rows="5" class="form-control rounded-3" placeholder="<?= __('Write your message...') ?>" required></textarea>
                                </div>
                            </div>
                            <div class="d-flex align-items-center gap-3 mt-4">
                                <button type="submit" class="btn btn-indigo px-4 rounded-pill"><?= __('Send Message') ?></button>
                                <span id="contact-feedback" class="small text-muted"></span>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Newsletter Section -->
    <section class="newsletter-section py-5 text-white" style="background-color: <?= h($store->primary_color ?? '#4f46e5') ?>;">
        <div class="container text-center">
            <h2 class="fw-bold mb-3">Stay Updated</h2>
            <p class="lead mb-4 opacity-75">Subscribe to our newsletter for the latest products and exclusive deals.</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <form class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden" method="POST">
                        <input type="email" class="form-control border-0 rounded-start px-4" placeholder="Your email address" required>
                        <button class="btn btn-light fw-semibold rounded-end px-4" type="submit">Subscribe</button>
                    </form>

                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <footer class="footer py-5 bg-dark text-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-4">
                    <h5 class="fw-bold mb-3">About Us</h5>
                    <p class="opacity-75"><?= h($store->description) ?></p>
                    <div class="mt-3 d-flex gap-3">
                        <a href="#" class="text-light fs-5 social-icon"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-light fs-5 social-icon"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-light fs-5 social-icon"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-light fs-5 social-icon"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row">
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h6 class="fw-bold mb-3">Quick Links</h6>
                            <ul class="list-unstyled opacity-75">
                                <li><a href="#" class="text-light text-decoration-none link-hover">Home</a></li>
                                <li><a href="#" class="text-light text-decoration-none link-hover">Products</a></li>
                                <li><a href="#" class="text-light text-decoration-none link-hover">About</a></li>
                                <li><a href="#" class="text-light text-decoration-none link-hover">Contact</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4 mb-3 mb-md-0">
                            <h6 class="fw-bold mb-3">Customer Service</h6>
                            <ul class="list-unstyled opacity-75">
                                <li><a href="#" class="text-light text-decoration-none link-hover">FAQ</a></li>
                                <li><a href="#" class="text-light text-decoration-none link-hover">Shipping Policy</a></li>
                                <li><a href="#" class="text-light text-decoration-none link-hover">Returns</a></li>
                            </ul>
                        </div>
                        <div class="col-md-4">
                            <h6 class="fw-bold mb-3">Contact</h6>
                            <ul class="list-unstyled opacity-75 small">
                                <li><i class="fas fa-envelope me-2"></i> info@<?= strtolower(str_replace(' ', '', h($store->name))) ?>.com</li>
                                <li><i class="fas fa-phone me-2"></i> (123) 456-7890</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            <hr class="my-4 border-light opacity-25">
            <p class="text-center small mb-0 opacity-75">© <?= date('Y') ?> <?= h($store->name) ?>. All rights reserved.</p>
        </div>
    </footer>

</div>
<!-- Styles -->
<style>
    /* General Hover Effects */
    .hover-scale,
    .hover-lift {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .hover-scale:hover {
        transform: translateY(-4px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    .hover-lift:hover {
        transform: translateY(-6px);
        box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }

    /* Colors */
    .text-indigo {
        color: #6366f1 !important;
    }

    .btn-indigo {
        background-color: #6366f1;
        color: #fff;
    }

    .btn-indigo:hover {
        background-color: #4f46e5;
    }

    .btn-outline-indigo {
        border-color: #6366f1;
        color: #6366f1;
    }

    .btn-outline-indigo:hover {
        background-color: #6366f1;
        color: #fff;
    }

    .bg-indigo {
        background-color: #4f46e5;
    }

    /* Hero Section */
    .banner-overlay {
        background: linear-gradient(to bottom right, rgba(0, 0, 0, 0.55), rgba(0, 0, 0, 0.35));
    }

    /* Newsletter */
    .newsletter-section input:focus {
        box-shadow: none;
        outline: none;
    }

    .newsletter-section button:hover {
        background-color: #fff;
        color: <?= h($store->primary_color ?? '#4f46e5') ?>;
        transition: 0.3s;
    }

    /* Footer */
    .social-icon:hover,
    .link-hover:hover {
        transform: translateY(-3px);
        transition: 0.3s;
        color: <?= h($store->primary_color ?? '#4f46e5') ?> !important;
    }
    /* Contact Form Animation */
    #contact-form-container {
        transition: all 0.4s ease;
    }
    .animate__fadeInUp {
        animation: fadeInUp 0.4s ease;
    }
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

</style>

<?= $this->Html->scriptBlock("
    $(document).ready(function() {
        $('.add-to-cart-btn').on('click', function() {
            const productId = $(this).data('product-id');
            const storeId = $(this).data('store-id');

            $.ajax({
                url: '" . $this->Url->build(['controller' => 'Carts', 'action' => 'add']) . "',
                type: 'POST',
                data: {
                    product_id: productId,
                    store_id: storeId,
                    quantity: 1,
                    _csrfToken: $('meta[name=\"csrfToken\"]').attr('content')
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
                    } else {
                        alert('Something went wrong, please try again.');
                    }
                },
                error: function(xhr, status, error) {
                    console.error(error);
                    alert('Error adding to cart.');
                }
            });
        });

        // Contact form toggle
        $('#show-contact-form').on('click', function() {
            const form = $('#contact-form-container');
            form.removeClass('d-none').addClass('animate__fadeInUp');
            $(this).hide();
        });

        $('#hide-contact-form').on('click', function() {
            $('#contact-form-container').addClass('d-none').removeClass('animate__fadeInUp');
            $('#show-contact-form').fadeIn();
        });


        // Support message submit
        $('#store-contact-form').on('submit', function(e){
            e.preventDefault();
            const form = $(this);
            const feedback = $('#contact-feedback');
            feedback.removeClass('text-success text-danger').text('');
            const data = form.serialize();
            $.ajax({
                url: '" . $this->Url->build(['controller' => 'SupportMessages', 'action' => 'addPublic']) . "',
                type: 'POST',
                data: data + '&_csrfToken=' + $('meta[name=\"csrfToken\"]').attr('content'),
                success: function(res){
                    if (res && res.success) {
                        feedback.addClass('text-success').text('" . __('Message sent successfully.') . "');
                        form.trigger('reset');
                    } else {
                        feedback.addClass('text-danger').text('" . __('Could not send message. Please check your inputs and try again.') . "');
                    }
                },
                error: function(){
                    feedback.addClass('text-danger').text('" . __('Server error. Please try again later.') . "');
                }
            });
        });
    });
") ?>