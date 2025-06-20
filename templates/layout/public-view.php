<!DOCTYPE html>
<html>
<head>
    <title><?= $store->name ?? 'Online Store' ?></title>
    <link rel="stylesheet" href="/css/storefront.css"> <!-- Optional: separate CSS for stores -->
    <!-- Bootstrap 5 CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
<header style="background: #333; color: #fff;">
    
    <nav class="store-nav row" style="background: #222;">
        <div class="store-header col-sm-2" style="padding: 0.2rem; text-align: center; float:left;">
            <h2 style="margin: 0;"><?= $store->name ?? 'Store' ?></h2>
        </div>
        <div class="col-sm-4"></div>
        <div class="nav-container col-sm-6"  style="max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 1rem;">
            <ul class="nav-links" style="display: flex; list-style: none; margin: 0; padding: 0;">
                <li style="padding: 1rem;">
                    <a href="#" style="color: #fff; text-decoration: none; font-weight: 500;">Home</a>
                </li>
                <li style="padding: 1rem;">
                    <a href="#" style="color: #fff; text-decoration: none; font-weight: 500;">Products</a>
                </li>
                <li style="padding: 1rem;">
                    <a href="#" style="color: #fff; text-decoration: none; font-weight: 500;">Categories</a>
                </li>
                <li style="padding: 1rem;">
                    <a href="#" style="color: #fff; text-decoration: none; font-weight: 500;">About</a>
                </li>
                <li style="padding: 1rem;">
                    <a href="#" style="color: #fff; text-decoration: none; font-weight: 500;">Contact</a>
                </li>
            </ul>
            
            <div class="nav-actions" style="display: flex; align-items: center; gap: 1rem;">
                <a href="#" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.2rem;">🛒</span>
                    <span>Cart</span>
                </a>
                <a href="#" style="color: #fff; text-decoration: none; display: flex; align-items: center; gap: 0.5rem;">
                    <span style="font-size: 1.2rem;">👤</span>
                    <span>Account</span>
                </a>
            </div>
        </div>
    </nav>
</header>

<style>
    /* Hover effects */
    .nav-links a:hover, .nav-actions a:hover {
        color: #4CAF50 !important;
        transition: color 0.3s ease;
    }
    
    /* Active link styling */
    .nav-links li {
        position: relative;
    }
    
    .nav-links li:hover::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 1rem;
        right: 1rem;
        height: 3px;
        background: #4CAF50;
    }
    
    /* Mobile responsiveness */
    @media (max-width: 768px) {
        .nav-container {
            flex-direction: column;
            padding: 1rem !important;
        }
        
        .nav-links {
            flex-direction: column;
            width: 100%;
            margin-bottom: 1rem !important;
        }
        
        .nav-links li {
            text-align: center;
            padding: 0.5rem !important;
        }
        
        .nav-actions {
            width: 100%;
            justify-content: center;
        }
    }
</style>

    <main class="container" >
        <?= $this->fetch('content') ?>
    </main>

    <footer style="background:#f1f1f1;padding:1rem;text-align:center;">
        © <?= date('Y') ?> <?= $store->name ?>
    </footer>
    <!-- Bootstrap 5 CSS -->
<!-- Bootstrap 5 JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            position: relative;
            overflow: hidden;
        }
        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('/img/store-covers/<?= h($store->cover_photo) ?>') center/cover;
            opacity: 0.1;
            z-index: 0;
        }
        .store-logo {
            height: 120px;
            width: 120px;
            object-fit: contain;
            border-radius: 50%;
            border: 4px solid white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
        .product-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }
        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .product-img-container {
            height: 200px;
            overflow: hidden;
        }
        .product-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        .product-card:hover .product-img {
            transform: scale(1.05);
        }
        .category-card {
            transition: all 0.3s ease;
            border-radius: 10px;
            text-align: center;
        }
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .category-icon {
            width: 60px;
            height: 60px;
            background: #ebf4ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 24px;
            color: #4f46e5;
        }
        .newsletter-section {
            background: #4f46e5;
            color: white;
        }
        .btn-indigo {
            background-color: #4f46e5;
            color: white;
        }
        .btn-indigo:hover {
            background-color: #4338ca;
            color: white;
        }
        .footer {
            background: #2d3748;
            color: white;
        }
        .footer a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }
        .footer a:hover {
            color: white;
            text-decoration: underline;
        }
        .social-icon {
            width: 36px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            margin-right: 8px;
        }
    </style>


</body>
</html>
