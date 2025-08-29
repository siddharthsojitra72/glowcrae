<?php
require_once __DIR__ . '/init.php';
require_once __DIR__ . '/db.php';
$pageTitle = isset($pageTitle) ? $pageTitle : 'GLOWCARE';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo $basePath; ?>/bootstrap.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <link rel="stylesheet" href="<?php echo $basePath; ?>/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Poppins:wght@400;500&display=swap" rel="stylesheet">
</head>

<body>
    <div class="announcement-bar">
        <div class="container text-center">
            <div id="announcementCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                        <p class="announcement-text">🎉 Orders Over $50 Ship for Free!</p>
                    </div>
                    <div class="carousel-item">
                        <p class="announcement-text">✨ New Arrival: Glowic Glow Serum – Reveal Radiant, Glowing Skin ✨</p>
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#announcementCarousel" data-bs-slide="prev"></button>
                <button class="carousel-control-next" type="button" data-bs-target="#announcementCarousel" data-bs-slide="next"></button>
            </div>
        </div>
    </div>

    <header class="border-bottom py-2 border-light ">
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light bg-white d-flex align-items-center">
                <div class="d-flex align-items-center">
                    <button class="navbar-toggler border-0 me-2 d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <button class="btn"><i class="bi bi-search fs-5"></i></button>
                </div>
                <a class="navbar-brand ms-auto" href="<?php echo $basePath; ?>/index.php">
                    <img src="<?php echo $basePath; ?>/assets/GLOWCARE.svg" alt="Logo" class="img-fluid" style="max-height:45px;" />
                </a>
                <div class="d-flex align-items-center ms-auto">
                    <?php if (is_logged_in()): ?>
                        <a href="<?php echo $basePath; ?>/wishlist.php" class="text-dark me-3 position-relative d-none d-lg-inline-block" title="Wishlist">
                            <i class="bi bi-heart fs-5"></i>
                            <?php 
                            $wishlistCount = getWishlistCount($_SESSION['user']['id']);
                            ?>
                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" <?php echo $wishlistCount <= 0 ? 'style="display: none;"' : ''; ?>><?php echo $wishlistCount; ?></span>
                        </a>
                        <a href="<?php echo $basePath; ?>/dashboard.php" class="text-dark me-3 d-none d-lg-inline-block" title="Dashboard"><i class="bi bi-speedometer2 fs-5"></i></a>
                        <a href="<?php echo $basePath; ?>/logout.php" class="text-dark me-3 d-none d-lg-inline-block" title="Logout"><i class="bi bi-box-arrow-right fs-5"></i></a>
                    <?php else: ?>
                        <a href="<?php echo $basePath; ?>/login.php" class="text-dark me-3 d-none d-lg-inline-block" title="Login"><i class="bi bi-person fs-5"></i></a>
                    <?php endif; ?>
                    <a href="<?php echo $basePath; ?>/cart.php" class="text-dark position-relative">
                        <i class="bi bi-cart3 fs-5"></i>
                        <?php 
                        $cartCount = getCartItemCount();
                        ?>
                        <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count" <?php echo $cartCount <= 0 ? 'style="display: none;"' : ''; ?>><?php echo $cartCount; ?></span>
                    </a>
                </div>
            </nav>
            <ul class="navbar-nav flex-row justify-content-center gap-4 mt-3 d-none d-lg-flex">
                <li class="nav-item"><a href="<?php echo $basePath; ?>/index.php" class="nav-link text-dark">Home</a></li>
                <li class="nav-item dropdown position-static">
                    <a class="nav-link dropdown-toggle text-dark" href="#" data-bs-toggle="dropdown">Shop</a>
                    <div class="dropdown-menu w-100 shadow border-0 mt-0">
                        <div class="container mega-menu py-4">
                            <div class="row g-4">
                                <div class="col-6 col-md-3 text-center">
                                    <a href="#"><img src="<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp" alt="All Products" class="img-fluid rounded" /><p class="mt-2 text-dark">All Products</p></a>
                                </div>
                                <div class="col-6 col-md-3 text-center">
                                    <a href="#"><img src="<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp" alt="Best Seller" class="img-fluid rounded" /><p class="mt-2 text-dark">Best Seller</p></a>
                                </div>
                                <div class="col-6 col-md-3 text-center">
                                    <a href="#"><img src="<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp" alt="New Arrivals" class="img-fluid rounded" /><p class="mt-2 text-dark">New Arrivals</p></a>
                                </div>
                                <div class="col-6 col-md-3 text-center">
                                    <a href="#"><img src="<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp" alt="Skincare Kits" class="img-fluid rounded" /><p class="mt-2 text-dark">Skincare Kits</p></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li class="nav-item"><a href="<?php echo $basePath; ?>/shop-by-concern.php" class="nav-link text-dark">Shop by Concern</a></li>
                <li class="nav-item"><a href="<?php echo $basePath; ?>/our-story.php" class="nav-link text-dark">Our Story</a></li>
                <li class="nav-item"><a href="<?php echo $basePath; ?>/learn.php" class="nav-link text-dark">Learn</a></li>
                <li class="nav-item"><a href="<?php echo $basePath; ?>/contact.php" class="nav-link text-dark">Contact Us</a></li>
                <li class="nav-item"><a href="<?php echo $basePath; ?>/faq.php" class="nav-link text-dark">FAQ</a></li>
            </ul>
        </div>
    </header>

    <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
        <div class="offcanvas-header">
            <a href="<?php echo $basePath; ?>/index.php" class="navbar-brand">
                <img src="<?php echo $basePath; ?>/assets/GLOWCARE.svg" alt="Logo" style="max-height:40px;" />
            </a>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>
        <div class="offcanvas-body d-flex flex-column">
            <ul class="list-unstyled flex-grow-1" id="rootMenu">
                <li><a href="<?php echo $basePath; ?>/index.php" class="d-block py-2">Home</a></li>
                <li>
                    <button class="btn w-100 text-start d-flex justify-content-between align-items-center py-2" data-bs-toggle="collapse" data-bs-target="#shopMenu">Shop <i class="bi bi-chevron-down"></i></button>
                    <div class="collapse" id="shopMenu">
                        <ul class="list-unstyled ps-3">
                            <li><a href="#" class="d-block py-1">All Products</a></li>
                            <li><a href="#" class="d-block py-1">Best Seller</a></li>
                            <li><a href="#" class="d-block py-1">New Arrivals</a></li>
                            <li><a href="#" class="d-block py-1">Skincare Kits</a></li>
                        </ul>
                    </div>
                </li>
                <li><a href="<?php echo $basePath; ?>/shop-by-concern.php" class="d-block py-2">Shop by Concern</a></li>
                <li><a href="<?php echo $basePath; ?>/our-story.php" class="d-block py-2">Our Story</a></li>
                <li><a href="<?php echo $basePath; ?>/learn.php" class="d-block py-2">Learn</a></li>
                <li><a href="<?php echo $basePath; ?>/contact.php" class="d-block py-2">Contact Us</a></li>
                <li><a href="<?php echo $basePath; ?>/faq.php" class="d-block py-2">FAQ</a></li>
            </ul>
            <div class="border-top pt-3">
                <?php if (!is_logged_in()): ?>
                    <a href="<?php echo $basePath; ?>/login.php" class="d-flex align-items-center mb-3"><i class="bi bi-person me-2 fs-5"></i> Log in</a>
                    <a href="<?php echo $basePath; ?>/register.php" class="d-flex align-items-center"><i class="bi bi-person-plus me-2 fs-5"></i> Create account</a>
                <?php else: ?>
                    <a href="<?php echo $basePath; ?>/wishlist.php" class="d-flex align-items-center mb-3 position-relative">
                        <i class="bi bi-heart me-2 fs-5"></i> My Wishlist
                        <?php 
                        $wishlistCount = getWishlistCount($_SESSION['user']['id']);
                        if ($wishlistCount > 0): ?>
                            <span class="badge bg-danger ms-2"><?php echo $wishlistCount; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="<?php echo $basePath; ?>/dashboard.php" class="d-flex align-items-center mb-3"><i class="bi bi-speedometer2 me-2 fs-5"></i> Dashboard</a>
                    <a href="<?php echo $basePath; ?>/logout.php" class="d-flex align-items-center"><i class="bi bi-box-arrow-right me-2 fs-5"></i> Logout</a>
                <?php endif; ?>
                <div class="social-icons d-flex gap-3 mt-3">
                    <a href="#"><i class="bi bi-facebook fs-5"></i></a>
                    <a href="#"><i class="bi bi-pinterest fs-5"></i></a>
                    <a href="#"><i class="bi bi-instagram fs-5"></i></a>
                    <a href="#"><i class="bi bi-tiktok fs-5"></i></a>
                </div>
            </div>
        </div>
    </div>


