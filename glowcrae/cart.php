<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

// Handle cart updates
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    if (isset($_POST['update_quantity'])) {
        $itemId = (int)$_POST['item_id'];
        $quantity = (int)$_POST['quantity'];
        updateCartQuantity($itemId, $quantity);
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
    
    if (isset($_POST['remove_item'])) {
        $itemId = (int)$_POST['item_id'];
        removeFromCart($itemId);
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
}

$cartItems = getCartItems();
$cartTotal = getCartTotal();

$pageTitle = 'Shopping Cart - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="container cart-section my-5">
    <h1 class="h3 fw-bold mb-4">Your Cart</h1>

    <?php if (empty($cartItems)): ?>
        <div class="text-center py-5">
            <i class="bi bi-cart3 display-1 text-muted"></i>
            <h2 class="h4 mt-3">Your cart is empty</h2>
            <p class="text-muted">Add some products to get started!</p>
            <a href="<?php echo $basePath; ?>/index.php" class="btn btn-brand">Continue Shopping</a>
        </div>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <?php foreach ($cartItems as $item): ?>
            <div class="info-box mb-3">
                <div class="d-flex flex-column flex-md-row align-items-start align-items-md-center gap-3">
                    <div class="ratio ratio-1x1" style="width: 96px;">
                        <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>" class="rounded-3 object-fit-cover">
                    </div>
                    <div class="flex-grow-1 w-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h2 class="h6 mb-1">
                                    <?php echo htmlspecialchars($item['name']); ?>
                                </h2>
                                <div class="text-muted small">$<?php echo number_format($item['price'], 2); ?> each</div>
                            </div>
                            <form method="post" class="d-inline">
                                <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                                <button type="button" class="btn btn-link text-danger p-0" data-bs-toggle="modal" data-bs-target="#removeItemModal" data-item-id="<?php echo $item['id']; ?>" data-item-name="<?php echo htmlspecialchars($item['name']); ?>">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        </div>
                        <div class="d-flex flex-wrap align-items-center justify-content-between mt-3 gap-3">
                            <div class="d-flex align-items-center">
                                <div class="input-group quantity-box" style="max-width: 140px;">
                                    <button type="button" class="btn btn-outline-brand decreaseQty" data-item-id="<?php echo $item['id']; ?>">-</button>
                                    <input type="number" class="form-control text-center itemQty" value="<?php echo $item['quantity']; ?>" min="1" max="99" data-item-id="<?php echo $item['id']; ?>" data-price="<?php echo $item['price']; ?>">
                                    <button type="button" class="btn btn-outline-brand increaseQty" data-item-id="<?php echo $item['id']; ?>">+</button>
                                </div>
                            </div>
                            <div class="text-end ms-auto">
                                <div class="fw-semibold price-main item-total-<?php echo $item['id']; ?>">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                                <div class="small text-muted">$<?php echo number_format($item['price'], 2); ?> each</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <a href="<?php echo $basePath; ?>/index.php" class="from-link">Continue shopping</a>
            </div>
        </div>

        <!-- Summary -->
        <div class="col-lg-4">
            <div class="info-box position-sticky" style="top: 90px;">
                <h2 class="h6 mb-3">Order Summary</h2>

                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Subtotal</span>
                    <span class="fw-semibold">$<?php echo number_format($cartTotal, 2); ?></span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Shipping</span>
                    <span class="text-muted"><?php echo $cartTotal >= 50 ? 'Free' : 'Calculated at checkout'; ?></span>
                </div>
                <div class="d-flex justify-content-between mb-3">
                    <span class="text-muted">Tax</span>
                    <span class="text-muted">Calculated at checkout</span>
                </div>

                <div class="d-flex justify-content-between py-2 border-top">
                    <span class="fw-semibold">Total</span>
                    <span class="fw-bold h6 mb-0" id="cart-total">$<?php echo number_format($cartTotal, 2); ?></span>
                </div>

                <a href="checkout.php" class="btn btn-brand w-100 mt-3">Proceed to Checkout</a>
                <div class="small text-muted mt-2">By placing your order, you agree to our Terms & Conditions.</div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>

<!-- Remove Item Modal -->
<div class="modal fade" id="removeItemModal" tabindex="-1" aria-labelledby="removeItemModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="removeItemModalLabel">
                    <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                    Remove Item
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-3">Are you sure you want to remove <strong id="itemNameToRemove"></strong> from your cart?</p>
                <div class="d-flex align-items-center text-muted small">
                    <i class="bi bi-info-circle me-2"></i>
                    This action cannot be undone.
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Cancel
                </button>
                <form method="post" class="d-inline" id="removeItemForm">
                    <input type="hidden" name="item_id" id="itemIdToRemove">
                    <button type="submit" name="remove_item" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i>Remove Item
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Auto-update quantity handlers
    function updateCartQuantity(itemId, quantity) {
        const formData = new FormData();
        formData.append('item_id', itemId);
        formData.append('quantity', quantity);
        
        fetch('update-cart-quantity.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update item total
                document.querySelector(`.item-total-${itemId}`).textContent = `$${data.itemTotal}`;
                
                // Update cart total
                document.getElementById('cart-total').textContent = `$${data.cartTotal}`;
                
                // Update cart count in header
                const cartCountElement = document.getElementById('cart-count');
                if (cartCountElement) {
                    cartCountElement.textContent = data.cartCount;
                    if (data.cartCount > 0) {
                        cartCountElement.style.display = '';
                    } else {
                        cartCountElement.style.display = 'none';
                    }
                }
            } else {
                console.error('Failed to update cart:', data.error);
            }
        })
        .catch(error => {
            console.error('Error updating cart:', error);
        });
    }

    // Increase quantity
    document.querySelectorAll('.increaseQty').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('.itemQty');
            const max = parseInt(input.getAttribute('max')) || 99;
            const current = parseInt(input.value);
            const itemId = btn.getAttribute('data-item-id');
            
            if (current < max) {
                const newQuantity = current + 1;
                input.value = newQuantity;
                updateCartQuantity(itemId, newQuantity);
            }
        });
    });
    
    // Decrease quantity
    document.querySelectorAll('.decreaseQty').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.parentElement.querySelector('.itemQty');
            const current = parseInt(input.value);
            const itemId = btn.getAttribute('data-item-id');
            
            if (current > 1) {
                const newQuantity = current - 1;
                input.value = newQuantity;
                updateCartQuantity(itemId, newQuantity);
            }
        });
    });

    // Direct input change
    document.querySelectorAll('.itemQty').forEach(input => {
        input.addEventListener('change', () => {
            const quantity = parseInt(input.value);
            const itemId = input.getAttribute('data-item-id');
            const min = parseInt(input.getAttribute('min')) || 1;
            const max = parseInt(input.getAttribute('max')) || 99;
            
            if (quantity >= min && quantity <= max) {
                updateCartQuantity(itemId, quantity);
            } else {
                // Reset to valid value
                input.value = quantity < min ? min : max;
                updateCartQuantity(itemId, input.value);
            }
        });
    });

    // Modal handler for remove item
    const removeItemModal = document.getElementById('removeItemModal');
    removeItemModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const itemId = button.getAttribute('data-item-id');
        const itemName = button.getAttribute('data-item-name');
        
        // Update modal content
        document.getElementById('itemNameToRemove').textContent = itemName;
        document.getElementById('itemIdToRemove').value = itemId;
    });
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>

