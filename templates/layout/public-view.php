<?php
$primary = $storeTheme->theme_primary_color ?? $store->primary_color ?? '#4f46e5';
$secondary = $storeTheme->theme_secondary_color ?? '#4338ca';
$background = $storeTheme->theme_background_color ?? '#ffffff';
$text = $storeTheme->theme_text_color ?? '#1f2937';
$button = $storeTheme->theme_button_color ?? $primary;
// Basic contrast: choose white text for dark colors, black for light
$onPrimary = '#ffffff';
if (preg_match('/^#?([a-f0-9]{6})$/i', $primary, $m)) {
	$hex = $m[1];
	$r = hexdec(substr($hex, 0, 2));
	$g = hexdec(substr($hex, 2, 2));
	$b = hexdec(substr($hex, 4, 2));
	// Perceived brightness
	$brightness = ($r * 299 + $g * 587 + $b * 114) / 1000;
	$onPrimary = $brightness > 140 ? '#000000' : '#ffffff';
}
?>
<!DOCTYPE html>
<html>

<head>
    <title><?= $store->name ?? 'Online Store' ?></title>
    <link rel="stylesheet" href="/css/storefront.css"> <!-- Optional: separate CSS for stores -->
    <?= $this->Html->meta('csrfToken', $this->request->getAttribute('csrfToken')) ?>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
        <?= $this->Html->script('jquery-3.7.0.min.js') ?>
	<style>
		:root {
			--color-primary: <?= h($primary) ?>;
			--color-secondary: <?= h($secondary) ?>;
			--color-on-primary: <?= h($onPrimary) ?>;
			--color-surface: <?= h($background) ?>;
			--color-on-surface: <?= h($text) ?>;
			--color-muted: #6b7280;
			--color-surface-2: #f9fafb;
		}
		.navbar.navbar-dark {
			background-color: var(--color-primary) !important;
		}
		.navbar .navbar-brand,
		.navbar .nav-link,
		.navbar .btn {
			color: var(--color-on-primary) !important;
		}
		.btn-primary, .btn-indigo {
			background-color: <?= h($button) ?> !important;
			border-color: <?= h($button) ?> !important;
			color: var(--color-on-primary) !important;
		}
		.btn-primary:hover, .btn-indigo:hover {
			filter: brightness(0.9);
			color: var(--color-on-primary) !important;
		}
		.link-primary {
			color: var(--color-primary) !important;
		}
		.footer {
			background: #2d3748;
			color: #ffffff;
		}
	</style>
</head>

<body>
	<header style="background: var(--color-surface); color: var(--color-on-surface);">

		<nav class="navbar navbar-expand-lg navbar-dark">
            <div class="container-fluid d-flex justify-content-between align-items-center">

                <!-- Left: Store Logo / Name -->
                <a class="navbar-brand fw-bold" href="#">
                    <?= h($store->name ?? 'My Store') ?>
                </a>

                <!-- Mobile Toggler -->
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#storeNavbar"
                    aria-controls="storeNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <!-- Center: Nav Links -->
                <div class="collapse navbar-collapse justify-content-center" id="storeNavbar">
                    <ul class="navbar-nav mb-2 mb-lg-0 text-center">
                        <li class="nav-item mx-2">
                            <a class="nav-link active" href="#">Home</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="#">Products</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="#">Categories</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="#">About</a>
                        </li>
                        <li class="nav-item mx-2">
                            <a class="nav-link" href="#">Contact</a>
                        </li>
                    </ul>
                </div>

                <!-- Right: Actions -->
                <div class="d-flex align-items-center gap-3">
                    <a href="#" class="nav-link text-white d-flex align-items-center">
                        <i class="bi bi-cart-fill me-1"></i> Cart
                    </a>
                    <a href="#" class="btn btn-outline-light btn-sm">Login</a>
                </div>
            </div>
        </nav>


    </header>

    <style>
        /* Hover effects */
        .nav-links a:hover,
        .nav-actions a:hover {
			color: var(--color-primary) !important;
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
			background: var(--color-primary);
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

<main class="container-fluid px-0">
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
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .product-card {
            transition: all 0.3s ease;
            border: none;
            border-radius: 10px;
            overflow: hidden;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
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
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .category-icon {
            width: 60px;
            height: 60px;
			background: var(--color-surface-2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
            font-size: 24px;
			color: var(--color-primary);
        }

        .newsletter-section {
			background: var(--color-primary);
			color: var(--color-on-primary);
        }

        .footer a {
            color: rgba(255, 255, 255, 0.8);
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
            background: rgba(255, 255, 255, 0.1);
            margin-right: 8px;
        }
    </style>


</body>

</html>