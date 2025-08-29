<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

// Handle add to cart
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['add_to_cart'])) {
    $productId = (int)$_POST['product_id'];
    $quantity = (int)$_POST['quantity'];
    $userId = is_logged_in() ? ($_SESSION['user']['id'] ?? null) : null;
    
    if ($productId && $quantity > 0) {
        addToCart($productId, $quantity, $userId);
        header('Location: ' . $_SERVER['REQUEST_URI'] . '?added=1');
        exit;
    }
}

// Get product by slug
$slug = $_GET['slug'] ?? '';
if (!$slug) {
    header('Location: index.php');
    exit;
}

$product = getProductBySlug($slug);
if (!$product) {
    header('Location: index.php');
    exit;
}

$user = $_SESSION['user'] ?? null;
$pageTitle = htmlspecialchars($product['name']) . ' - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<div class="container my-5">
    <div class="row g-5">
        <!-- Gallery -->
        <div class="col-lg-6">
            <!-- Main Image Display -->
            <div class="product-gallery mb-4">
                <div class="main-image-container position-relative bg-light rounded-3 overflow-hidden" style="aspect-ratio: 1/1;">
                    <img id="mainProductImage" 
                         src="<?php echo $basePath; ?>/<?php echo htmlspecialchars($product['image_url']); ?>" 
                         class="w-100 h-100" 
                         alt="<?php echo htmlspecialchars($product['name']); ?>" 
                         style="object-fit: contain; transition: transform 0.3s ease;" />
                    
                    <!-- Navigation Arrows -->
                    <button class="btn btn-light position-absolute top-50 start-0 translate-middle-y ms-3 rounded-circle p-2 shadow-sm" 
                            id="prevImage" style="width: 40px; height: 40px; opacity: 0.8;">
                        <i class="bi bi-chevron-left"></i>
                    </button>
                    <button class="btn btn-light position-absolute top-50 end-0 translate-middle-y me-3 rounded-circle p-2 shadow-sm" 
                            id="nextImage" style="width: 40px; height: 40px; opacity: 0.8;">
                        <i class="bi bi-chevron-right"></i>
                    </button>
                </div>
                
                <!-- Thumbnails -->
                <div class="thumbnails-container mt-3">
                    <div class="row g-2">
                        <div class="col-4">
                            <div class="thumbnail-item position-relative overflow-hidden rounded-2 border border-2 cursor-pointer active-thumbnail" 
                                 data-image="<?php echo $basePath; ?>/<?php echo htmlspecialchars($product['image_url']); ?>"
                                 style="aspect-ratio: 1/1; transition: all 0.3s ease;">
                                <img src="<?php echo $basePath; ?>/<?php echo htmlspecialchars($product['image_url']); ?>" 
                                     class="w-100 h-100" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                     style="object-fit: contain;" />
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="thumbnail-item position-relative overflow-hidden rounded-2 border border-2 cursor-pointer" 
                                 data-image="<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp"
                                 style="aspect-ratio: 1/1; transition: all 0.3s ease;">
                                <img src="<?php echo $basePath; ?>/assets/24K-Gold-Face-Mask.webp" 
                                     class="w-100 h-100" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?> - View 2" 
                                     style="object-fit: contain;" />
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="thumbnail-item position-relative overflow-hidden rounded-2 border border-2 cursor-pointer" 
                                 data-image="<?php echo $basePath; ?>/assets/Bright-Eye-Cream.webp"
                                 style="aspect-ratio: 1/1; transition: all 0.3s ease;">
                                <img src="<?php echo $basePath; ?>/assets/Bright-Eye-Cream.webp" 
                                     class="w-100 h-100" 
                                     alt="<?php echo htmlspecialchars($product['name']); ?> - View 3" 
                                     style="object-fit: contain;" />
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Info -->
        <div class="col-lg-6">
            <span class="text-success mb-2 fw-semibold d-block">In Stock</span>
            <!-- Ratings -->
            <div class="rating mb-2 d-flex align-items-center">
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-fill text-warning"></i>
                <i class="bi bi-star-half text-warning"></i>
                <i class="bi bi-star text-secondary"></i>
                <span class="ms-2 text-muted">4.3 (120 reviews)</span>
            </div>
            <h2 class="mb-2 fw-bold"><?php echo htmlspecialchars($product['name']); ?></h2>

            <p class="text-muted mb-4">
                <?php echo htmlspecialchars($product['description'] ?: $product['short_description']); ?>
            </p>

            <!-- Price -->
            <div class="mb-4">
                <span class="h3 price-main">$<?php echo number_format($product['price'], 2); ?></span>
                <?php if ($product['compare_price']): ?>
                <span class="text-muted text-decoration-line-through ms-2">$<?php echo number_format($product['compare_price'], 2); ?></span>
                <?php endif; ?>
            </div>

            <?php if (isset($_GET['added'])): ?>
            <div class="alert alert-success mb-4">
                <i class="bi bi-check-circle"></i> Product added to cart successfully!
            </div>
            <?php endif; ?>

            <!-- Add to Cart Form -->
            <form method="post" class="mb-4">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                
                <!-- Quantity + Add to Cart -->
                <div class="d-flex mb-4 gap-5">
                    <div class="input-group quantity-box">
                        <button class="btn btn-outline-brand" type="button" id="decreaseQty">-</button>
                        <input type="number" name="quantity" id="quantityInput" class="form-control text-center" value="1" min="1" max="<?php echo $product['stock_quantity']; ?>" />
                        <button class="btn btn-outline-brand" type="button" id="increaseQty">+</button>
                    </div>
                    <button type="submit" name="add_to_cart" class="btn cart-btn flex-fill" <?php echo $product['stock_quantity'] <= 0 ? 'disabled' : ''; ?>>
                        <i class="bi bi-cart"></i> <?php echo $product['stock_quantity'] <= 0 ? 'Out of Stock' : 'Add to Cart'; ?>
                    </button>
                </div>
            </form>

            <!-- Actions -->
            <div class="d-flex gap-2 mb-4">
                <a href="<?php echo $basePath; ?>/cart.php" class="btn buy-btn flex-fill">View Cart</a>
                <?php if ($user): ?>
                    <button class="btn btn-outline-danger wishlist-btn" 
                            data-product-id="<?php echo $product['id']; ?>"
                            title="<?php echo isInWishlist($product['id'], $user['id']) ? 'Remove from wishlist' : 'Add to wishlist'; ?>">
                        <?php if (isInWishlist($product['id'], $user['id'])): ?>
                            <i class="bi bi-heart-fill"></i>
                        <?php else: ?>
                            <i class="bi bi-heart"></i>
                        <?php endif; ?>
                    </button>
                <?php else: ?>
                    <a href="<?php echo $basePath; ?>/login.php" class="btn btn-outline-danger" title="Login to add to wishlist">
                        <i class="bi bi-heart"></i>
                    </a>
                <?php endif; ?>
            </div>

            <!-- Trust Badges -->
            <div class="trust-badges mt-4">
                <div class="row g-2">
                    <div class="col-12">
                        <div class="trust-item d-flex align-items-center p-3 border border-2" style="border-color: #d4a574 !important; background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border-radius: 12px;">
                            <div class="trust-icon me-3">
                                <i class="bi bi-shield-check-fill fs-3" style="color: #d4a574;"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold" style="color: #8b4513;">30-Day Money Back Guarantee</h6>
                                <small style="color: #6b4423;">Not satisfied? Get your money back within 30 days, no questions asked.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="trust-item d-flex align-items-center p-3 border border-2" style="border-color: #d4a574 !important; background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border-radius: 12px;">
                            <div class="trust-icon me-3">
                                <i class="bi bi-lock-fill fs-3" style="color: #d4a574;"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold" style="color: #8b4513;">100% Secure Payments</h6>
                                <small style="color: #6b4423;">Your payment information is encrypted and secure with SSL protection.</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="trust-item d-flex align-items-center p-3 border border-2" style="border-color: #d4a574 !important; background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border-radius: 12px;">
                            <div class="trust-icon me-3">
                                <i class="bi bi-truck fs-3" style="color: #d4a574;"></i>
                            </div>
                            <div>
                                <h6 class="mb-1 fw-bold" style="color: #8b4513;">Free Fast Delivery</h6>
                                <small style="color: #6b4423;">Free shipping on orders over $50. Express delivery available.</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Product Details Section -->
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <!-- Product Information Tabs -->
            <ul class="nav nav-tabs border-0" id="productTabs" role="tablist" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border-radius: 15px; padding: 8px;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold px-4 py-3 border-0 product-tab" id="description-tab" data-bs-toggle="tab" data-bs-target="#description" type="button" role="tab"
                            style="background: #d4a574 !important; color: white !important; border-radius: 10px; margin-right: 5px; transition: all 0.3s ease;">
                        Product Details
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold px-4 py-3 border-0 product-tab" id="ingredients-tab" data-bs-toggle="tab" data-bs-target="#ingredients" type="button" role="tab"
                            style="background: transparent !important; color: #8b4513 !important; border-radius: 10px; margin-right: 5px; transition: all 0.3s ease;">
                        Key Ingredients
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold px-4 py-3 border-0 product-tab" id="usage-tab" data-bs-toggle="tab" data-bs-target="#usage" type="button" role="tab"
                            style="background: transparent !important; color: #8b4513 !important; border-radius: 10px; margin-right: 5px; transition: all 0.3s ease;">
                        How to Use
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold px-4 py-3 border-0 product-tab" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews" type="button" role="tab"
                            style="background: transparent !important; color: #8b4513 !important; border-radius: 10px; transition: all 0.3s ease;">
                        Reviews (120)
                    </button>
                </li>
            </ul>
            
            <div class="tab-content border-0 shadow-sm" id="productTabsContent" style="background: white; border-radius: 15px; margin-top: -1px;">
                <!-- Product Details Tab -->
                <div class="tab-pane fade show active" id="description" role="tabpanel">
                    <div class="p-5">
                        <h4 class="mb-4 fw-bold" style="color: #8b4513;">About This Product</h4>
                        <p class="mb-4 fs-6 lh-lg" style="color: #6b4423;"><?php echo htmlspecialchars($product['description'] ?: $product['short_description']); ?></p>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="benefits-section p-4 rounded-3" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border: 1px solid #e8dcc6;">
                                    <h5 class="mb-4 fw-bold" style="color: #8b4513;">Key Benefits</h5>
                                    <ul class="list-unstyled">
                                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill me-3 fs-5" style="color: #d4a574;"></i><span style="color: #6b4423;">Deep hydration for 24 hours</span></li>
                                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill me-3 fs-5" style="color: #d4a574;"></i><span style="color: #6b4423;">Reduces fine lines and wrinkles</span></li>
                                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill me-3 fs-5" style="color: #d4a574;"></i><span style="color: #6b4423;">Brightens and evens skin tone</span></li>
                                        <li class="mb-3 d-flex align-items-center"><i class="bi bi-check-circle-fill me-3 fs-5" style="color: #d4a574;"></i><span style="color: #6b4423;">Suitable for all skin types</span></li>
                                        <li class="mb-0 d-flex align-items-center"><i class="bi bi-check-circle-fill me-3 fs-5" style="color: #d4a574;"></i><span style="color: #6b4423;">Dermatologically tested</span></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="specs-section p-4 rounded-3" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border: 1px solid #e8dcc6;">
                                    <h5 class="mb-4 fw-bold" style="color: #8b4513;">Product Specifications</h5>
                                    <table class="table table-borderless mb-0">
                                        <tr><td class="py-2 fw-semibold" style="color: #8b4513;">Size:</td><td class="py-2" style="color: #6b4423;">50ml / 1.7 fl oz</td></tr>
                                        <tr><td class="py-2 fw-semibold" style="color: #8b4513;">Skin Type:</td><td class="py-2" style="color: #6b4423;">All skin types</td></tr>
                                        <tr><td class="py-2 fw-semibold" style="color: #8b4513;">Texture:</td><td class="py-2" style="color: #6b4423;">Lightweight cream</td></tr>
                                        <tr><td class="py-2 fw-semibold" style="color: #8b4513;">Fragrance:</td><td class="py-2" style="color: #6b4423;">Light botanical scent</td></tr>
                                        <tr><td class="py-2 fw-semibold" style="color: #8b4513;">Cruelty-Free:</td><td class="py-2" style="color: #6b4423;">Yes</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Ingredients Tab -->
                <div class="tab-pane fade" id="ingredients" role="tabpanel">
                    <div class="p-5">
                        <h4 class="mb-4 fw-bold" style="color: #8b4513;">Key Active Ingredients</h4>
                        <div class="row g-4">
                            <div class="col-md-6">
                                <div class="ingredient-item p-4 rounded-3 mb-3 shadow-sm" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border: 1px solid #e8dcc6;">
                                    <h6 class="fw-bold mb-2" style="color: #d4a574;">Hyaluronic Acid</h6>
                                    <p class="mb-0" style="color: #6b4423;">Provides intense hydration and plumps the skin, reducing the appearance of fine lines.</p>
                                </div>
                                <div class="ingredient-item p-4 rounded-3 mb-3 shadow-sm" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border: 1px solid #e8dcc6;">
                                    <h6 class="fw-bold mb-2" style="color: #d4a574;">Vitamin C</h6>
                                    <p class="mb-0" style="color: #6b4423;">Powerful antioxidant that brightens skin and protects against environmental damage.</p>
                                </div>
                                <div class="ingredient-item p-4 rounded-3 mb-3 shadow-sm" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border: 1px solid #e8dcc6;">
                                    <h6 class="fw-bold mb-2" style="color: #d4a574;">Niacinamide</h6>
                                    <p class="mb-0" style="color: #6b4423;">Helps minimize pores, regulate oil production, and improve skin texture.</p>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="ingredient-item p-4 rounded-3 mb-3 shadow-sm" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border: 1px solid #e8dcc6;">
                                    <h6 class="fw-bold mb-2" style="color: #d4a574;">Peptides</h6>
                                    <p class="mb-0" style="color: #6b4423;">Stimulate collagen production for firmer, more youthful-looking skin.</p>
                                </div>
                                <div class="ingredient-item p-4 rounded-3 mb-3 shadow-sm" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border: 1px solid #e8dcc6;">
                                    <h6 class="fw-bold mb-2" style="color: #d4a574;">Botanical Extracts</h6>
                                    <p class="mb-0" style="color: #6b4423;">Natural plant extracts that soothe and nourish the skin.</p>
                                </div>
                                <div class="ingredient-item p-4 rounded-3 mb-3 shadow-sm" style="background: linear-gradient(135deg, #faf8f5 0%, #f5f1eb 100%); border: 1px solid #e8dcc6;">
                                    <h6 class="fw-bold mb-2" style="color: #d4a574;">Ceramides</h6>
                                    <p class="mb-0" style="color: #6b4423;">Restore and maintain the skin's natural barrier for long-lasting hydration.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Usage Tab -->
                <div class="tab-pane fade" id="usage" role="tabpanel">
                    <div class="p-4">
                        <h4 class="mb-3">How to Use</h4>
                        <div class="row g-4">
                            <div class="col-md-8">
                                <div class="usage-steps">
                                    <div class="step-item d-flex mb-4">
                                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <span class="fw-bold">1</span>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold">Cleanse Your Face</h6>
                                            <p class="mb-0">Start with a gentle cleanser to remove dirt, oil, and makeup from your skin.</p>
                                        </div>
                                    </div>
                                    <div class="step-item d-flex mb-4">
                                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <span class="fw-bold">2</span>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold">Apply Toner (Optional)</h6>
                                            <p class="mb-0">Use a gentle toner to balance your skin's pH and prepare it for the cream.</p>
                                        </div>
                                    </div>
                                    <div class="step-item d-flex mb-4">
                                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <span class="fw-bold">3</span>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold">Apply the Cream</h6>
                                            <p class="mb-0">Take a small amount and gently massage into your face and neck using upward circular motions.</p>
                                        </div>
                                    </div>
                                    <div class="step-item d-flex mb-4">
                                        <div class="step-number bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <span class="fw-bold">4</span>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold">Follow with SPF (Morning)</h6>
                                            <p class="mb-0">Always apply sunscreen during your morning routine to protect your skin.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="usage-tips bg-light p-4 rounded-3">
                                    <h6 class="fw-bold mb-3">Pro Tips</h6>
                                    <ul class="list-unstyled small">
                                        <li class="mb-2"><i class="bi bi-lightbulb-fill text-warning me-2"></i>Use twice daily for best results</li>
                                        <li class="mb-2"><i class="bi bi-lightbulb-fill text-warning me-2"></i>A little goes a long way</li>
                                        <li class="mb-2"><i class="bi bi-lightbulb-fill text-warning me-2"></i>Patch test before first use</li>
                                        <li class="mb-2"><i class="bi bi-lightbulb-fill text-warning me-2"></i>Store in a cool, dry place</li>
                                        <li class="mb-2"><i class="bi bi-lightbulb-fill text-warning me-2"></i>Results visible in 2-4 weeks</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Reviews Tab -->
                <div class="tab-pane fade" id="reviews" role="tabpanel">
                    <div class="p-4">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="review-summary text-center p-4 bg-light rounded-3">
                                    <div class="display-4 fw-bold text-primary">4.3</div>
                                    <div class="rating mb-2">
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-fill text-warning"></i>
                                        <i class="bi bi-star-half text-warning"></i>
                                    </div>
                                    <p class="mb-0">Based on 120 reviews</p>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="reviews-list">
                                    <div class="review-item border-bottom pb-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">Sarah M.</h6>
                                                <div class="rating">
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                </div>
                                            </div>
                                            <small class="text-muted">2 weeks ago</small>
                                        </div>
                                        <p class="mb-0">"Amazing product! My skin feels so much smoother and hydrated. I've been using it for a month and can already see a difference in my fine lines."</p>
                                    </div>
                                    <div class="review-item border-bottom pb-3 mb-3">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">Jessica L.</h6>
                                                <div class="rating">
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star text-secondary"></i>
                                                </div>
                                            </div>
                                            <small class="text-muted">1 month ago</small>
                                        </div>
                                        <p class="mb-0">"Great moisturizer! Absorbs quickly and doesn't leave any greasy residue. Perfect for my combination skin."</p>
                                    </div>
                                    <div class="review-item">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <div>
                                                <h6 class="mb-1">Emily R.</h6>
                                                <div class="rating">
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-half text-warning"></i>
                                                </div>
                                            </div>
                                            <small class="text-muted">3 weeks ago</small>
                                        </div>
                                        <p class="mb-0">"Love the lightweight texture and how it makes my skin glow. Definitely repurchasing!"</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<section class="faq-section">
    <div class="container">
        <h2 class="faq-title">Frequently Asked Questions</h2>

        <!-- Tabs -->
        <ul class="nav flex-nowrap faq-tabs" id="faqTabs" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="usage-tab" data-bs-toggle="tab" data-bs-target="#usage" type="button" role="tab">
                    Product Usage
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                    Orders & Payments
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="support-tab" data-bs-toggle="tab" data-bs-target="#support" type="button" role="tab">
                    Customer Support
                </button>
            </li>
        </ul>

        <!-- Tab Content -->
        <div class="tab-content mt-4" id="faqTabContent">
            <div class="tab-pane fade show active" id="usage" role="tabpanel">
                <div class="accordion" id="usageAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q1">
                                How do I know the correct order to apply my skincare products?
                            </button>
                        </h2>
                        <div id="q1" class="accordion-collapse collapse" data-bs-parent="#usageAccordion">
                            <div class="accordion-body">
                                The general rule is to apply products from thinnest to thickest:
                                <ul>
                                    <li>Cleanser</li>
                                    <li>Toner</li>
                                    <li>Serum</li>
                                    <li>Moisturizer</li>
                                    <li>Sunscreen (AM)</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q2">
                                How do I choose the right product for my skin type?
                            </button>
                        </h2>
                        <div id="q2" class="accordion-collapse collapse" data-bs-parent="#usageAccordion">
                            <div class="accordion-body">
                                Each product page includes recommendations for skin types. You can also take our
                                skin type quiz or contact support for personalized help.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="orders" role="tabpanel">
                <div class="accordion" id="ordersAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q3">
                                What payment methods do you accept?
                            </button>
                        </h2>
                        <div id="q3" class="accordion-collapse collapse" data-bs-parent="#ordersAccordion">
                            <div class="accordion-body">
                                We accept major credit and debit cards (Visa, MasterCard, AmEx), PayPal, and digital
                                wallets like Apple Pay and Google Pay.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-pane fade" id="support" role="tabpanel">
                <div class="accordion" id="supportAccordion">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#q4">
                                How can I contact Glowic customer support?
                            </button>
                        </h2>
                        <div id="q4" class="accordion-collapse collapse" data-bs-parent="#supportAccordion">
                            <div class="accordion-body">
                                You can reach us at <a href="mailto:support@glowic.com">support@glowic.com</a> or
                                <a href="tel:+18001234567">+1 (800) 123-4567</a>.
                                Our team is available Monday–Friday, 9 AM – 5 PM EST.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
    var thumbsSwiper = new Swiper('.thumbs-swiper', {
        spaceBetween: 10,
        slidesPerView: 4,
        freeMode: true,
        watchSlidesProgress: true,
    });
    var mainSwiper = new Swiper('.main-swiper', {
        spaceBetween: 10,
        navigation: { nextEl: '.swiper-button-next', prevEl: '.swiper-button-prev' },
        thumbs: { swiper: thumbsSwiper },
    });
    // Quantity JS
    const qtyInput = document.getElementById('quantityInput');
    document.getElementById('increaseQty').addEventListener('click', () => {
        qtyInput.value = parseInt(qtyInput.value) + 1;
    });
    document.getElementById('decreaseQty').addEventListener('click', () => {
        if (parseInt(qtyInput.value) > 1) {
            qtyInput.value = parseInt(qtyInput.value) - 1;
        }
    });

    // Enhanced Tab Styling
    document.addEventListener('DOMContentLoaded', function() {
        const tabButtons = document.querySelectorAll('#productTabs .product-tab');
        
        // Function to update tab styling based on actual active content
        function updateTabStyling() {
            // Find which tab content is actually visible
            const activeTabContent = document.querySelector('.tab-pane.show.active');
            let activeTabId = '';
            
            if (activeTabContent) {
                switch(activeTabContent.id) {
                    case 'description':
                        activeTabId = 'description-tab';
                        break;
                    case 'ingredients':
                        activeTabId = 'ingredients-tab';
                        break;
                    case 'usage':
                        activeTabId = 'usage-tab';
                        break;
                    case 'reviews':
                        activeTabId = 'reviews-tab';
                        break;
                }
            }
            
            // Update styling based on actual active content
            tabButtons.forEach(btn => {
                if (btn.id === activeTabId) {
                    btn.style.setProperty('background', '#d4a574', 'important');
                    btn.style.setProperty('color', 'white', 'important');
                } else {
                    btn.style.setProperty('background', 'transparent', 'important');
                    btn.style.setProperty('color', '#8b4513', 'important');
                }
            });
        }
        
        // Listen for Bootstrap tab events
        tabButtons.forEach(button => {
            button.addEventListener('shown.bs.tab', function() {
                setTimeout(updateTabStyling, 10);
            });
            
            button.addEventListener('click', function() {
                // Multiple updates to ensure consistency
                setTimeout(updateTabStyling, 10);
                setTimeout(updateTabStyling, 100);
                setTimeout(updateTabStyling, 300);
            });
            
            // Hover effects
            button.addEventListener('mouseenter', function() {
                const activeContent = document.querySelector('.tab-pane.show.active');
                let isCurrentlyActive = false;
                
                if (activeContent) {
                    switch(activeContent.id) {
                        case 'description':
                            isCurrentlyActive = (this.id === 'description-tab');
                            break;
                        case 'ingredients':
                            isCurrentlyActive = (this.id === 'ingredients-tab');
                            break;
                        case 'usage':
                            isCurrentlyActive = (this.id === 'usage-tab');
                            break;
                        case 'reviews':
                            isCurrentlyActive = (this.id === 'reviews-tab');
                            break;
                    }
                }
                
                if (!isCurrentlyActive) {
                    this.style.setProperty('background', 'rgba(212, 165, 116, 0.2)', 'important');
                }
            });
            
            button.addEventListener('mouseleave', function() {
                updateTabStyling();
            });
        });
        
        // Initial styling and periodic check
        updateTabStyling();
        
        // Observer to watch for tab content changes
        const observer = new MutationObserver(function(mutations) {
            mutations.forEach(function(mutation) {
                if (mutation.type === 'attributes' && 
                    (mutation.attributeName === 'class' || mutation.attributeName === 'aria-selected')) {
                    updateTabStyling();
                }
            });
        });
        
        // Observe all tab buttons and content for changes
        tabButtons.forEach(button => {
            observer.observe(button, { attributes: true });
        });
        
        const tabContents = document.querySelectorAll('.tab-pane');
        tabContents.forEach(content => {
            observer.observe(content, { attributes: true });
        });
        
        // Force update every 200ms for the first 3 seconds to ensure styling sticks
        let checkCount = 0;
        const styleChecker = setInterval(() => {
            updateTabStyling();
            checkCount++;
            if (checkCount > 15) {
                clearInterval(styleChecker);
            }
        }, 200);
    });

    // Product Gallery Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const mainImage = document.getElementById('mainProductImage');
        const thumbnails = document.querySelectorAll('.thumbnail-item');
        const prevBtn = document.getElementById('prevImage');
        const nextBtn = document.getElementById('nextImage');
        let currentImageIndex = 0;
        
        const images = Array.from(thumbnails).map(thumb => thumb.dataset.image);
        
        // Thumbnail click functionality
        thumbnails.forEach((thumb, index) => {
            thumb.addEventListener('click', function() {
                currentImageIndex = index;
                updateMainImage();
                updateActiveThumbnail();
            });
            
            // Hover effects
            thumb.addEventListener('mouseenter', function() {
                if (!this.classList.contains('active-thumbnail')) {
                    this.style.borderColor = '#d4a574';
                    this.style.opacity = '0.8';
                }
            });
            
            thumb.addEventListener('mouseleave', function() {
                if (!this.classList.contains('active-thumbnail')) {
                    this.style.borderColor = '#dee2e6';
                    this.style.opacity = '0.6';
                }
            });
        });
        
        // Navigation arrows
        prevBtn.addEventListener('click', function() {
            currentImageIndex = currentImageIndex > 0 ? currentImageIndex - 1 : images.length - 1;
            updateMainImage();
            updateActiveThumbnail();
        });
        
        nextBtn.addEventListener('click', function() {
            currentImageIndex = currentImageIndex < images.length - 1 ? currentImageIndex + 1 : 0;
            updateMainImage();
            updateActiveThumbnail();
        });
        
        // Update main image
        function updateMainImage() {
            mainImage.src = images[currentImageIndex];
        }
        
        // Update active thumbnail
        function updateActiveThumbnail() {
            thumbnails.forEach((thumb, index) => {
                if (index === currentImageIndex) {
                    thumb.classList.add('active-thumbnail');
                    thumb.style.borderColor = '#d4a574';
                    thumb.style.opacity = '1';
                } else {
                    thumb.classList.remove('active-thumbnail');
                    thumb.style.borderColor = '#dee2e6';
                    thumb.style.opacity = '0.6';
                }
            });
        }
        
        // Initialize
        updateActiveThumbnail();
        
        // Main image hover effect
        mainImage.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.02)';
        });
        
        mainImage.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });

    // Wishlist functionality for product page
    document.addEventListener('click', function(e) {
        if (e.target.classList.contains('wishlist-btn') || e.target.closest('.wishlist-btn')) {
            e.preventDefault();
            const button = e.target.classList.contains('wishlist-btn') ? e.target : e.target.closest('.wishlist-btn');
            const productId = button.dataset.productId;
            const heartIcon = button.querySelector('i');
            
            // Show loading state
            const originalIcon = heartIcon.className;
            heartIcon.className = 'bi bi-hourglass-split';
            button.disabled = true;
            
            fetch('toggle-wishlist.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `product_id=${productId}&action=toggle`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    if (data.action === 'added') {
                        heartIcon.className = 'bi bi-heart-fill';
                        button.title = 'Remove from wishlist';
                        showNotification('Added to wishlist', 'success');
                    } else {
                        heartIcon.className = 'bi bi-heart';
                        button.title = 'Add to wishlist';
                        showNotification('Removed from wishlist', 'success');
                    }
                } else {
                    heartIcon.className = originalIcon;
                    showNotification(data.message || 'Error updating wishlist', 'error');
                }
            })
            .catch(error => {
                heartIcon.className = originalIcon;
                showNotification('Error updating wishlist', 'error');
            })
            .finally(() => {
                button.disabled = false;
            });
        }
    });

    // Show notification function
    function showNotification(message, type = 'success') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.cart-notification');
        existingNotifications.forEach(notification => notification.remove());

        // Create notification element
        const notification = document.createElement('div');
        notification.className = `cart-notification alert alert-${type === 'success' ? 'success' : 'danger'} position-fixed`;
        notification.style.cssText = `
            top: 20px;
            right: 20px;
            z-index: 9999;
            min-width: 300px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border: none;
            border-radius: 8px;
        `;
        
        notification.innerHTML = `
            <div class="d-flex align-items-center">
                <i class="bi bi-${type === 'success' ? 'check-circle-fill' : 'exclamation-triangle-fill'} me-2"></i>
                <span>${message}</span>
                <button type="button" class="btn-close ms-auto" onclick="this.parentElement.parentElement.remove()"></button>
            </div>
        `;

        document.body.appendChild(notification);

        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentElement) {
                notification.remove();
            }
        }, 5000);
    }
    
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>

