<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';
require_login();

$user = $_SESSION['user'];
$pageTitle = 'My Wishlist - GLOWCARE';

// Get user's wishlist items
$wishlistItems = getWishlistItems($user['id']);
$cartCount = getCartItemCount();

include __DIR__ . '/inc/header.php';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="py-3" style="background-color: #f8f9fa;">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?php echo $basePath; ?>/index.php" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">My Wishlist</li>
        </ol>
    </div>
</nav>

<section class="py-5">
    <div class="container">
        <!-- Header -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-2">My Wishlist ❤️</h1>
                        <p class="text-muted mb-0">Your saved favorite products</p>
                    </div>
                    <div class="d-none d-md-block">
                        <img src="<?php echo $basePath; ?>/assets/GLOWCARE.svg" alt="Glowcare" style="height: 40px; opacity: 0.7;">
                    </div>
                </div>
            </div>
        </div>

        <?php if (empty($wishlistItems)): ?>
            <!-- Empty Wishlist -->
            <div class="row">
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="bi bi-heart fs-1 text-muted mb-4"></i>
                        <h4 class="mb-3">Your wishlist is empty</h4>
                        <p class="text-muted mb-4">Start adding products you love to your wishlist!</p>
                        <a href="<?php echo $basePath; ?>/index.php" class="btn btn-primary">
                            <i class="bi bi-bag-plus me-2"></i>Start Shopping
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <!-- Wishlist Items -->
            <div class="row g-4">
                <?php foreach ($wishlistItems as $item): ?>
                <div class="col-lg-3 col-md-4 col-sm-6" data-wishlist-item="<?php echo $item['product_id']; ?>">
                    <div class="card border-0 shadow-sm h-100 product-card">
                        <div class="position-relative overflow-hidden">
                            <img src="<?php echo $basePath; ?>/<?php echo $item['image_url']; ?>" 
                                 class="card-img-top" alt="<?php echo htmlspecialchars($item['name']); ?>"
                                 style="height: 250px; object-fit: cover;">
                            
                            <!-- Wishlist Remove Button -->
                            <button class="btn btn-danger btn-sm position-absolute top-0 end-0 m-2 remove-wishlist-btn" 
                                    data-product-id="<?php echo $item['product_id']; ?>"
                                    title="Remove from wishlist">
                                <i class="bi bi-heart-fill"></i>
                            </button>
                            
                            <!-- Stock Status -->
                            <?php if ($item['stock_quantity'] <= 0): ?>
                                <div class="position-absolute bottom-0 start-0 end-0 bg-danger text-white text-center py-2">
                                    <small class="fw-semibold">Out of Stock</small>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="card-body d-flex flex-column">
                            <div class="mb-2">
                                <?php if (!empty($item['category_name'])): ?>
                                    <small class="text-muted"><?php echo htmlspecialchars($item['category_name']); ?></small>
                                <?php endif; ?>
                            </div>
                            
                            <h5 class="card-title mb-2">
                                <a href="<?php echo $basePath; ?>/product.php?slug=<?php echo $item['slug']; ?>" 
                                   class="text-decoration-none text-dark">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </a>
                            </h5>
                            
                            <p class="card-text text-muted small mb-3 flex-grow-1">
                                <?php echo htmlspecialchars($item['short_description']); ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <span class="h5 fw-bold text-primary mb-0">$<?php echo number_format($item['price'], 2); ?></span>
                                    <?php if ($item['compare_price'] && $item['compare_price'] > $item['price']): ?>
                                        <small class="text-muted text-decoration-line-through ms-2">
                                            $<?php echo number_format($item['compare_price'], 2); ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="d-grid gap-2">
                                <?php if ($item['stock_quantity'] > 0): ?>
                                    <button class="btn btn-primary add-to-cart-btn" 
                                            data-product-id="<?php echo $item['product_id']; ?>">
                                        <i class="bi bi-cart-plus me-2"></i>Add to Cart
                                    </button>
                                <?php else: ?>
                                    <button class="btn btn-outline-secondary" disabled>
                                        <i class="bi bi-x-circle me-2"></i>Out of Stock
                                    </button>
                                <?php endif; ?>
                                
                                <a href="<?php echo $basePath; ?>/product.php?slug=<?php echo $item['slug']; ?>" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-2"></i>View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Wishlist Actions -->
            <div class="row mt-5">
                <div class="col-12">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body">
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-2">Found something you love?</h5>
                                    <p class="text-muted mb-0">Add multiple items to your cart or continue shopping for more products.</p>
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <button class="btn btn-success me-2" id="addAllToCartBtn">
                                        <i class="bi bi-cart-plus me-2"></i>Add All to Cart
                                    </button>
                                    <a href="<?php echo $basePath; ?>/index.php" class="btn btn-outline-primary">
                                        <i class="bi bi-bag-plus me-2"></i>Continue Shopping
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
// Remove from wishlist
document.addEventListener('click', function(e) {
    if (e.target.closest('.remove-wishlist-btn')) {
        const btn = e.target.closest('.remove-wishlist-btn');
        const productId = btn.getAttribute('data-product-id');
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';
        
        fetch('toggle-wishlist.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&action=remove`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Remove the item from DOM
                const itemCard = document.querySelector(`[data-wishlist-item="${productId}"]`);
                itemCard.style.transition = 'opacity 0.3s ease';
                itemCard.style.opacity = '0';
                setTimeout(() => {
                    itemCard.remove();
                    
                    // Check if wishlist is now empty
                    const remainingItems = document.querySelectorAll('[data-wishlist-item]');
                    if (remainingItems.length === 0) {
                        location.reload(); // Reload to show empty state
                    }
                }, 300);
                
                showAlert('success', 'Removed from wishlist');
            } else {
                showAlert('danger', data.message || 'Error removing from wishlist');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-heart-fill"></i>';
            }
        })
        .catch(error => {
            showAlert('danger', 'Error removing from wishlist');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-heart-fill"></i>';
        });
    }
});

// Add to cart
document.addEventListener('click', function(e) {
    if (e.target.closest('.add-to-cart-btn')) {
        const btn = e.target.closest('.add-to-cart-btn');
        const productId = btn.getAttribute('data-product-id');
        
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Adding...';
        
        fetch('add-to-cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&quantity=1`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showAlert('success', 'Added to cart successfully!');
                
                // Update cart count in header
                const cartBadge = document.querySelector('.cart-count');
                if (cartBadge) {
                    cartBadge.textContent = data.cartCount;
                }
                
                btn.innerHTML = '<i class="bi bi-check-circle me-2"></i>Added!';
                setTimeout(() => {
                    btn.disabled = false;
                    btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i>Add to Cart';
                }, 2000);
            } else {
                showAlert('danger', data.message || 'Error adding to cart');
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i>Add to Cart';
            }
        })
        .catch(error => {
            showAlert('danger', 'Error adding to cart');
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i>Add to Cart';
        });
    }
});

// Add all to cart
document.getElementById('addAllToCartBtn')?.addEventListener('click', function() {
    const btn = this;
    const addToCartBtns = document.querySelectorAll('.add-to-cart-btn:not(:disabled)');
    
    if (addToCartBtns.length === 0) {
        showAlert('warning', 'No items available to add to cart');
        return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Adding All...';
    
    let completed = 0;
    let errors = 0;
    
    addToCartBtns.forEach(addBtn => {
        const productId = addBtn.getAttribute('data-product-id');
        
        fetch('add-to-cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `product_id=${productId}&quantity=1`
        })
        .then(response => response.json())
        .then(data => {
            completed++;
            if (!data.success) errors++;
            
            if (completed === addToCartBtns.length) {
                if (errors === 0) {
                    showAlert('success', `All ${completed} items added to cart!`);
                } else {
                    showAlert('warning', `${completed - errors} items added, ${errors} failed`);
                }
                
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i>Add All to Cart';
                
                // Update cart count
                setTimeout(() => location.reload(), 1500);
            }
        })
        .catch(error => {
            completed++;
            errors++;
            
            if (completed === addToCartBtns.length) {
                showAlert('danger', `Error adding items to cart`);
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-cart-plus me-2"></i>Add All to Cart';
            }
        });
    });
});

function showAlert(type, message) {
    // Create toast container if it doesn't exist
    let toastContainer = document.getElementById('toast-container');
    if (!toastContainer) {
        toastContainer = document.createElement('div');
        toastContainer.id = 'toast-container';
        toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
        toastContainer.style.zIndex = '9999';
        document.body.appendChild(toastContainer);
    }
    
    // Create toast element
    const toastId = 'toast-' + Date.now();
    const toastDiv = document.createElement('div');
    toastDiv.id = toastId;
    toastDiv.className = `toast align-items-center text-bg-${type} border-0`;
    toastDiv.setAttribute('role', 'alert');
    toastDiv.setAttribute('aria-live', 'assertive');
    toastDiv.setAttribute('aria-atomic', 'true');
    
    const iconMap = {
        'success': 'bi-check-circle-fill',
        'danger': 'bi-exclamation-triangle-fill',
        'warning': 'bi-exclamation-triangle-fill',
        'info': 'bi-info-circle-fill'
    };
    
    toastDiv.innerHTML = `
        <div class="d-flex">
            <div class="toast-body d-flex align-items-center">
                <i class="bi ${iconMap[type] || 'bi-info-circle-fill'} me-2"></i>
                ${message}
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    `;
    
    toastContainer.appendChild(toastDiv);
    
    // Initialize and show toast
    const toast = new bootstrap.Toast(toastDiv, {
        autohide: true,
        delay: 4000
    });
    toast.show();
    
    // Remove toast element after it's hidden
    toastDiv.addEventListener('hidden.bs.toast', () => {
        toastDiv.remove();
    });
}
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>
