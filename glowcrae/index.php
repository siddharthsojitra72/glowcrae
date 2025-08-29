<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

$pageTitle = 'GLOWCARE - Premium Skincare Products';

// Get featured products for the homepage
$featuredProducts = getProducts(8, true);
$cartItemCount = getCartItemCount();
$user = $_SESSION['user'] ?? null;

include __DIR__ . '/inc/header.php';
?>


    <section class="hero-section py-5 bg-opacity-10">
        <div class="container">

            <!-- Main Swiper -->
            <div class="swiper hero-swiper mb-4">
                <div class="swiper-wrapper">

                    <!-- Slide 1 -->
                    <div class="swiper-slide">
                        <div class="row align-items-center">
                            <div class="col-lg-6 order-2 order-lg-1">
                                <h2 class="h2 fw-bold text-uppercase">Embrace Natural Glow</h2>
                                <a href="best-sellers.php" class="btn hero-btn rounded-pill mt-3">
                                    Explore Now <i class="bi bi-arrow-right ms-2 rounded-circle"></i>
                                </a>
                                <p class="mt-3">Discover the nourishing power of our Botanical Radiance Cream.</p>
                            </div>
                            <div
                                class="col-lg-6 d-flex justify-content-center align-items-end order-1 order-lg-2 gap-3">
                                <img src="assets/hero-section-img.jpg" alt="Woman using cream"
                                    class="img-fluid rounded shadow" style="max-width: 350px;">
                                <a href="product.php?id=1" class="d-none d-md-block card  p-2 text-decoration-none text-dark">
                                    <img src="assets/hero-product-img.jpg" alt="Botanical Radiance Cream"
                                        class="img-fluid rounded">
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <p class="mb-0 small">Botanical Radiance Cream</p>
                                        <span class="btn btn-outline-primary btn-sm rounded-circle hero-product-btn">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="swiper-slide">
                        <div class="row align-items-center">
                            <div class="col-lg-6 order-2 order-lg-1">
                                <h2 class="h2 fw-bold text-uppercase">Hydration Reimagined</h2>
                                <a href="product.php?id=2" class="btn rounded-pill mt-3 hero-btn">
                                    View Product <i class="bi bi-arrow-right ms-2 rounded-circle"></i>
                                </a>
                                <p class="mt-3">Our HydraBoost Gel locks in moisture all day long.</p>
                            </div>
                            <div
                                class="col-lg-6 d-flex justify-content-center align-items-end order-1 order-lg-2 gap-3">
                                <img src="assets/hero-section-img2.jpg" alt="HydraBoost Gel"
                                    class="img-fluid rounded shadow" style="max-width: 350px;">
                                <a href="product.php?id=2" class="d-none d-md-block card  p-2 text-decoration-none text-dark">
                                    <img src="assets/hero-product-img1.jpg" alt="HydraBoost Gel"
                                        class="img-fluid rounded">
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <p class="mb-0 small">HydraBoost Gel</p>
                                        <span class="btn btn-outline-primary btn-sm rounded-circle hero-product-btn">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="swiper-slide">
                        <div class="row align-items-center">
                            <div class="col-lg-6 order-2 order-lg-1">
                                <h2 class="h2 fw-bold text-uppercase">Premium Skincare</h2>
                                <a href="shop-by-concern.php" class="btn hero-btn rounded-pill mt-3">
                                    Discover More <i class="bi bi-arrow-right ms-2 rounded-circle"></i>
                                </a>
                                <p class="mt-3">Experience luxury with our premium skincare line.</p>
                            </div>
                            <div
                                class="col-lg-6 d-flex justify-content-center align-items-end order-1 order-lg-2 gap-3">
                                <img src="assets/hero-section-img3.jpg" alt="Premium Skincare"
                                    class="img-fluid rounded shadow" style="max-width: 350px;">
                                <a href="product.php?id=3" class="d-none d-md-block card  p-2 text-decoration-none text-dark">
                                    <img src="assets/hero-product-img2.jpg" alt="Premium Skincare Set"
                                        class="img-fluid rounded">
                                    <div class="d-flex justify-content-between align-items-center mt-2">
                                        <p class="mb-0 small">Premium Skincare Set</p>
                                        <span
                                            class="btn btn-outline-primary btn-sm rounded-circle hero-product-btn hero-product-btn">
                                            <i class="bi bi-arrow-right"></i>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            <!-- Controls -->
            <div class="d-flex flex-column flex-lg-row justify-content-between align-items-center gap-3">
                <!-- Thumbnails -->
                <div class="swiper thumb-swiper mx-0 w-100" style="max-width: 350px;">
                    <div class="swiper-wrapper text-left">
                        <div class="swiper-slide"><button><img src="assets/hero-product-img.jpg"
                                    class="img-fluid rounded" alt=""></button></div>
                        <div class="swiper-slide"><button><img src="assets/hero-product-img1.jpg"
                                    class="img-fluid rounded" alt=""></button></div>
                        <div class="swiper-slide"><button><img src="assets/hero-product-img2.jpg"
                                    class="img-fluid rounded" alt=""></button></div>
                    </div>
                </div>

                <!-- Slide Counter -->
                <div class="d-flex align-items-center gap-3">
                    <div id="slideCounter"
                        class="border rounded-circle d-flex align-items-center justify-content-center"
                        style="width:60px;height:60px;">
                        1 / 3
                    </div>
                    <div id="progressIndicators" class="d-flex align-items-end flex-column gap-2"></div>
                </div>
            </div>
        </div>
    </section>


    <section class="container my-5">
        <!-- Header -->
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-5 gap-3">
            <div>
                <h2 class="h3 bold best-sellers-heading">Shop Our Best Sellers</h2>
                <p class="text-muted mt-2 mb-0" style="max-width: 500px;">
                    Discover our best-selling products that have been loved by our customers.
                </p>
            </div>
            <a href="<?php echo $basePath; ?>/best-sellers.php" class="btn best-seller-btn">
                View All Products
            </a>
        </div>

        <!-- Product Grid -->
        <div class="row g-4">
            <?php foreach ($featuredProducts as $product): ?>
            <div class="col-6 col-lg-4 col-xl-3">
                <div class="card h-100 border-0 position-relative product-card">
                    <!-- Wishlist Button -->
                    <?php if ($user): ?>
                        <button class="btn btn-sm position-absolute top-0 end-0 m-2 wishlist-btn z-1" 
                                data-product-id="<?php echo $product['id']; ?>"
                                style="background: rgba(255,255,255,0.9); border: 1px solid #ddd;">
                            <?php if (isInWishlist($product['id'], $user['id'])): ?>
                                <i class="bi bi-heart-fill text-danger"></i>
                            <?php else: ?>
                                <i class="bi bi-heart"></i>
                            <?php endif; ?>
                        </button>
                    <?php endif; ?>
                    
                    <a href="<?php echo $basePath; ?>/product.php?slug=<?php echo urlencode($product['slug']); ?>" class="text-decoration-none text-dark">
                        <div class="ratio ratio-1x1">
                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" class="w-100 h-100 object-fit-cover rounded-top" alt="<?php echo htmlspecialchars($product['name']); ?>">
                        </div>
                    </a>
                    <div class="card-body p-3">
                        <a href="<?php echo $basePath; ?>/product.php?slug=<?php echo urlencode($product['slug']); ?>" class="text-decoration-none text-dark">
                            <h3 class="h6 fw-semibold mb-2"><?php echo htmlspecialchars($product['name']); ?></h3>
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <?php if ($product['compare_price']): ?>
                                <span class="text-muted text-decoration-line-through small">$<?php echo number_format($product['compare_price'], 2); ?></span>
                                <?php endif; ?>
                                <span class="fw-medium">$<?php echo number_format($product['price'], 2); ?></span>
                            </div>
                        </a>
                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-primary btn-sm flex-grow-1 quick-add-to-cart" 
                                    data-product-id="<?php echo $product['id']; ?>" 
                                    data-product-slug="<?php echo htmlspecialchars($product['slug']); ?>"
                                    <?php echo $product['stock_quantity'] <= 0 ? 'disabled' : ''; ?>>
                                <i class="bi bi-cart-plus"></i> 
                                <?php echo $product['stock_quantity'] <= 0 ? 'Out of Stock' : 'Quick Add'; ?>
                            </button>
                            <?php if ($user): ?>
                                <button class="btn btn-outline-danger btn-sm wishlist-btn" 
                                        data-product-id="<?php echo $product['id']; ?>"
                                        title="<?php echo isInWishlist($product['id'], $user['id']) ? 'Remove from wishlist' : 'Add to wishlist'; ?>">
                                    <?php if (isInWishlist($product['id'], $user['id'])): ?>
                                        <i class="bi bi-heart-fill"></i>
                                    <?php else: ?>
                                        <i class="bi bi-heart"></i>
                                    <?php endif; ?>
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </section>


    <section class="our-story-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <div class="our-story_img text-center">
                        <img src="./assets/ourStory.png" alt="Glowic skincare products" class="rounded" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ps-lg-5 text-start">
                        <h2>Our Story</h2>
                        <p class="mb-4">At Glowic, we believe radiant skin begins with simplicity and care.
                            Our mission is to help you achieve healthy, glowing skin through
                            clean, high-quality products that deliver real results. With every
                            formula, we focus on what matters — effectiveness, purity, and your
                            confidence. Glowic is more than skincare — it's a journey to glowing
                            self-assurance, one step at a time.
                        </p>
                        <a href="#" class="our_btn text-decoration-none px-4 py-2 rounded-pill">
                            Learn More <i class="bi bi-arrow-right ms-2"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5 routine-section">
        <div class="container">
            <!-- Section Title -->
            <h2 class="h3 h-md-1 text-center mb-5 fw-semibold">
                Your Glowic Routine
            </h2>

            <!-- Steps Grid -->
            <div class="row text-center g-4 g-md-4 mb-4">
                <!-- Step 1 -->
                <div class="col-6 col-lg-3 routine-step">
                    <img src="assets/Skin1.svg" alt="Step 1 - Glowic Cleanser" class="mx-auto d-block">
                    <h4 class="mt-2 h5 fw-semibold">Step 1</h4>
                    <p class="fs-6">Cleanse with Glowic Hydrating Cleanser.</p>
                </div>
                <!-- Step 2 -->
                <div class="col-6 col-lg-3 routine-step">
                    <img src="assets/Skin2.svg" alt="Step 2 - Glowic Toner" class="mx-auto d-block">
                    <h4 class="mt-2 h5 fw-semibold">Step 2</h4>
                    <p class="fs-6">Apply Glowic Nourishing Toner.</p>
                </div>
                <!-- Step 3 -->
                <div class="col-6 col-lg-3 routine-step">
                    <img src="assets/Skin3.svg" alt="Step 3 - Glowic Serum" class="mx-auto d-block">
                    <h4 class="mt-2 h5 fw-semibold">Step 3</h4>
                    <p class="fs-6">Use Glowic Brightening Serum.</p>
                </div>
                <!-- Step 4 -->
                <div class="col-6 col-lg-3 routine-step">
                    <img src="assets/Skin4.svg" alt="Step 4 - Glowic Moisturizer" class="mx-auto d-block">
                    <h4 class="mt-2 h5 fw-semibold">Step 4</h4>
                    <p class="fs-6">Finish with Glowic Moisturizer.</p>
                </div>
            </div>

            <!-- Button -->
            <div class="text-center">
                <a href="<?php echo $basePath; ?>/best-sellers.php" class="btn rounded-pill px-4 py-2 skincare-kits">
                    Shop the Routine
                </a>
            </div>
        </div>
    </section>

    <section class="container review-sider ">
        <h2 class="text-center fw-bold mb-5">What Our Customers Say</h2>

        <!-- Swiper -->
        <div class="swiper mySwiper pb-5 px-3">
            <div class="swiper-wrapper">

                <!-- Review 1 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="review-name">Alexa M.</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#AB8872"
                                class="opacity-50" viewBox="0 0 24 24">
                                <path
                                    d="M8,4H4A4,4,0,0,0,0,8v4a2,2,0,0,0,2,2H7.91A6.006,6.006,0,0,1,2,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,8,4Z" />
                                <path
                                    d="M22,4H18a4,4,0,0,0-4,4v4a2,2,0,0,0,2,2h5.91A6.006,6.006,0,0,1,16,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,22,4Z" />
                            </svg>
                        </div>
                        <p class="review-text">
                            I've tried countless serums, but nothing compares to the Glowic Glow Serum! It leaves my
                            skin deeply hydrated, visibly brighter, and incredibly smooth. This is a must-have in any
                            skincare routine!
                        </p>
                    </div>
                </div>

                <!-- Review 2 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="review-name">Maya S.</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#AB8872"
                                class="opacity-50" viewBox="0 0 24 24">
                                <path
                                    d="M8,4H4A4,4,0,0,0,0,8v4a2,2,0,0,0,2,2H7.91A6.006,6.006,0,0,1,2,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,8,4Z" />
                                <path
                                    d="M22,4H18a4,4,0,0,0-4,4v4a2,2,0,0,0,2,2h5.91A6.006,6.006,0,0,1,16,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,22,4Z" />
                            </svg>
                        </div>
                        <p class="review-text">
                            The Glowic Overnight Glow Mask has completely transformed my skin. Every morning after using
                            it, I wake up to soft, luminous skin. It's now a permanent part of my nighttime routine.
                        </p>
                    </div>
                </div>

                <!-- Review 3 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="review-name">Sophia L.</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#AB8872"
                                class="opacity-50" viewBox="0 0 24 24">
                                <path
                                    d="M8,4H4A4,4,0,0,0,0,8v4a2,2,0,0,0,2,2H7.91A6.006,6.006,0,0,1,2,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,8,4Z" />
                                <path
                                    d="M22,4H18a4,4,0,0,0-4,4v4a2,2,0,0,0,2,2h5.91A6.006,6.006,0,0,1,16,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,22,4Z" />
                            </svg>
                        </div>
                        <p class="review-text">
                            I'm obsessed with the Glowic Sun Shield SPF 50! It's ultra-lightweight, non-greasy, and
                            blends flawlessly under makeup. I feel protected and radiant all day long.
                        </p>
                    </div>
                </div>

                <!-- Review 4 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="review-name">Ella R.</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#AB8872"
                                class="opacity-50" viewBox="0 0 24 24">
                                <path
                                    d="M8,4H4A4,4,0,0,0,0,8v4a2,2,0,0,0,2,2H7.91A6.006,6.006,0,0,1,2,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,8,4Z" />
                                <path
                                    d="M22,4H18a4,4,0,0,0-4,4v4a2,2,0,0,0,2,2h5.91A6.006,6.006,0,0,1,16,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,22,4Z" />
                            </svg>
                        </div>
                        <p class="review-text">
                            The Glowic Starter Kit is the ultimate skincare essential. It includes everything you need
                            to get started, and the results speak for themselves—my skin has never looked this good!
                        </p>
                    </div>
                </div>

                <!-- Review 5 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="review-name">Taylor K.</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#AB8872"
                                class="opacity-50" viewBox="0 0 24 24">
                                <path
                                    d="M8,4H4A4,4,0,0,0,0,8v4a2,2,0,0,0,2,2H7.91A6.006,6.006,0,0,1,2,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,8,4Z" />
                                <path
                                    d="M22,4H18a4,4,0,0,0-4,4v4a2,2,0,0,0,2,2h5.91A6.006,6.006,0,0,1,16,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,22,4Z" />
                            </svg>
                        </div>
                        <p class="review-text">
                            The Glowic Vitamin C Booster has faded my dark spots significantly in just a few weeks. My
                            complexion is more even and glowing than ever before!
                        </p>
                    </div>
                </div>

                <!-- Review 6 -->
                <div class="swiper-slide">
                    <div class="review-card">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h3 class="review-name">Jordan P.</h3>
                            <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36" fill="#AB8872"
                                class="opacity-50" viewBox="0 0 24 24">
                                <path
                                    d="M8,4H4A4,4,0,0,0,0,8v4a2,2,0,0,0,2,2H7.91A6.006,6.006,0,0,1,2,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,8,4Z" />
                                <path
                                    d="M22,4H18a4,4,0,0,0-4,4v4a2,2,0,0,0,2,2h5.91A6.006,6.006,0,0,1,16,19a1,1,0,0,0,0,2,8.009,8.009,0,0,0,8-8V6A2,2,0,0,0,22,4Z" />
                            </svg>
                        </div>
                        <p class="review-text">
                            As someone with sensitive skin, I was hesitant to try new products, but the Glowic Calming
                            Toner is gentle yet effective. No irritation, just hydrated, happy skin!
                        </p>
                    </div>
                </div>

            </div>

            <!-- Pagination -->
            <div class="swiper-pagination mt-4"></div>
        </div>
    </section>


    <footer class="footer pt-5 pb-3">
        <div class="container">
            <div class="row g-4">

                <!-- Logo and Info -->
                <div class="col-12 col-md-6 col-lg-3 menu-link">
                    <div class="footer-logo mb-3">
                        <a href="/">
                            <img src="assets/GLOWCARE.svg" alt="Glowcare Logo">
                        </a>
                    </div>
                    <p class="small">
                        GLOWCARE delivers clean, science-backed skincare to nourish your skin and reveal its natural
                        glow.
                    </p>
                    <ul class="list-unstyled small">
                        <li><strong>Email:</strong> <a href="mailto:support@glowcare.com">support@glowcare.com</a></li>
                        <li><strong>Phone:</strong> <a href="tel:+18001234567">+1 (800) 123-4567</a></li>
                        <li><strong>Address:</strong> 123 Glowcare Lane, Beauty City, GJ 395010, India</li>
                    </ul>
                </div>

                <!-- Explore -->
                <div class="col-6 col-md-6 col-lg-3 menu-link">
                    <h5 class="fw-semibold mb-3">Explore Glowcare</h5>
                    <ul class="list-unstyled small">
                        <li><a href="/index.html">Home</a></li>
                        <li><a href="/shop">Shop</a></li>
                        <li><a href="/concern">Shop by Concern</a></li>
                        <li><a href="/learn.html">Learn</a></li>
                        <li><a href="/contact.html">Contact Us</a></li>
                        <li><a href="./faq.html">FAQ</a></li>
                    </ul>
                </div>

                <!-- Help & Support -->
                <div class="col-6 col-md-6 col-lg-3 menu-link">
                    <h5 class="fw-semibold mb-3">Help & Support</h5>
                    <ul class="list-unstyled small">
                        <li><a href="/shipping-returns">Shipping & Returns</a></li>
                        <li><a href="/track-order">Track Your Order</a></li>
                        <li><a href="/privacy-policy">Privacy Policy</a></li>
                        <li><a href="/terms">Terms & Conditions</a></li>
                        <li><a href="/wholesale">Wholesale Inquiries</a></li>
                    </ul>
                </div>

                <!-- Newsletter -->
                <div class="col-12 col-md-6 col-lg-3 menu-link">
                    <h5 class="fw-semibold mb-3">Join the Glowcare Community</h5>
                    <form id="newsletterForm" class="position-relative mb-3">
                        <input type="email" id="newsletterEmail" class="form-control newsletter-input"
                            placeholder="Your email address" required>
                        <button type="submit" class="btn-arrow" aria-label="Submit Email">
                            ➜
                        </button>
                        <div id="newsletterMsg" class="small mt-2"></div>
                    </form>
                    <p class="small">Share your details to get store info, updates, and brand news.</p>

                    <!-- Socials -->
                    <h6 class="small fw-medium mt-4">Follow Us</h6>
                    <div class="d-flex gap-3 small">
                        <a href="https://facebook.com" target="_blank">Facebook</a>
                        <a href="https://instagram.com" target="_blank">Instagram</a>
                        <a href="https://twitter.com" target="_blank">Twitter</a>
                        <a href="https://pinterest.com" target="_blank">Pinterest</a>
                    </div>
                </div>
            </div>

            <!-- Bottom -->
            <div class="text-center small mt-4 pt-3 border-top">
                &copy; <span id="year"></span> GLOWCARE. All rights reserved.
            </div>
        </div>
    </footer>



    <script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>
    <script src="./bootstrap.bundle.min.js"></script>
    <script src="./js/theme.js"></script>
</body>

</html>