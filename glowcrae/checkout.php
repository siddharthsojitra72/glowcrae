<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

// Get cart items
$cartItems = getCartItems();
$cartTotal = getCartTotal();

if (empty($cartItems)) {
    header('Location: cart.php');
    exit;
}

// Handle order submission
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && isset($_POST['place_order'])) {
    error_log("Checkout form submitted with data: " . print_r($_POST, true));
    $customerName = trim($_POST['customer_name']);
    $customerEmail = trim($_POST['customer_email']);
    $customerPhone = trim($_POST['customer_phone']);
    $shippingAddress = trim($_POST['shipping_address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $zipCode = trim($_POST['zip_code']);
    $paymentMethod = $_POST['payment_method'];
    
    // Basic validation
    if (empty($customerName) || empty($customerEmail) || empty($shippingAddress)) {
        $error = 'Please fill in all required fields.';
    } else {
        // Debug: Log the checkout attempt
        error_log("Checkout attempt - Customer: $customerName, Email: $customerEmail, Cart Total: $cartTotal");
        try {
            $pdo->beginTransaction();
            
            // Generate order number
            $orderNumber = 'ORD-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
            
            // Create order with user_id if logged in
            $userId = isset($_SESSION['user']) ? $_SESSION['user']['id'] : null;
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, order_number, customer_name, customer_email, shipping_address, payment_method, total_amount, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$userId, $orderNumber, $customerName, $customerEmail, $shippingAddress, $paymentMethod, $cartTotal]);
            
            $orderId = $pdo->lastInsertId();
            
            // Create order items
            foreach ($cartItems as $item) {
                $itemTotal = $item['price'] * $item['quantity'];
                $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price, total) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price'], $itemTotal]);
                
                // Update product stock
                $stmt = $pdo->prepare("UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?");
                $stmt->execute([$item['quantity'], $item['product_id']]);
            }
            
            // Clear cart
            clearCart();
            
            $pdo->commit();
            
            // Redirect to success page
            header('Location: order-success.php?order=' . $orderNumber);
            exit;
            
        } catch (Exception $e) {
            $pdo->rollback();
            error_log("Checkout error: " . $e->getMessage());
            $error = 'There was an error processing your order. Please try again. Error: ' . $e->getMessage();
        }
    }
}

$pageTitle = 'Checkout - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="d-flex align-items-center mb-4">
                    <h1 class="h3 fw-bold mb-0">Checkout</h1>
                    <div class="ms-auto">
                        <span class="badge bg-light text-dark">Total: $<?php echo number_format($cartTotal, 2); ?></span>
                    </div>
                </div>

                <?php if (isset($error)): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <form method="post" class="row g-4">
                    <!-- Customer Information -->
                    <div class="col-12">
                        <div class="info-box">
                            <h3 class="h5 mb-3">Customer Information</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">Full Name *</label>
                                    <input type="text" name="customer_name" class="form-control" value="<?php echo isset($_POST['customer_name']) ? htmlspecialchars($_POST['customer_name']) : ''; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Email Address *</label>
                                    <input type="email" name="customer_email" class="form-control" value="<?php echo isset($_POST['customer_email']) ? htmlspecialchars($_POST['customer_email']) : ''; ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">Phone Number</label>
                                    <input type="tel" name="customer_phone" class="form-control" value="<?php echo isset($_POST['customer_phone']) ? htmlspecialchars($_POST['customer_phone']) : ''; ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Shipping Address -->
                    <div class="col-12">
                        <div class="info-box">
                            <h3 class="h5 mb-3">Shipping Address</h3>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label">Street Address *</label>
                                    <input type="text" name="shipping_address" class="form-control" value="<?php echo isset($_POST['shipping_address']) ? htmlspecialchars($_POST['shipping_address']) : ''; ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">City *</label>
                                    <input type="text" name="city" class="form-control" value="<?php echo isset($_POST['city']) ? htmlspecialchars($_POST['city']) : ''; ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">State *</label>
                                    <input type="text" name="state" class="form-control" value="<?php echo isset($_POST['state']) ? htmlspecialchars($_POST['state']) : ''; ?>" required>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label">ZIP Code *</label>
                                    <input type="text" name="zip_code" class="form-control" value="<?php echo isset($_POST['zip_code']) ? htmlspecialchars($_POST['zip_code']) : ''; ?>" required>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Method -->
                    <div class="col-12">
                        <div class="info-box">
                            <h3 class="h5 mb-3">Payment Method</h3>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="credit_card" value="credit_card" checked>
                                        <label class="form-check-label" for="credit_card">
                                            <i class="bi bi-credit-card me-2"></i>Credit Card
                                        </label>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="payment_method" id="paypal" value="paypal">
                                        <label class="form-check-label" for="paypal">
                                            <i class="bi bi-paypal me-2"></i>PayPal
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3 p-3 bg-light rounded">
                                <small class="text-muted">
                                    <i class="bi bi-info-circle me-1"></i>
                                    This is a demo checkout. No actual payment will be processed.
                                </small>
                            </div>
                        </div>
                    </div>

                    <!-- Order Summary -->
                    <div class="col-12">
                        <div class="info-box">
                            <h3 class="h5 mb-3">Order Summary</h3>
                            <?php foreach ($cartItems as $item): ?>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <img src="<?php echo htmlspecialchars($item['image_url']); ?>" alt="" style="width: 40px; height: 40px; object-fit: cover;" class="rounded me-3">
                                    <div>
                                        <div class="fw-semibold"><?php echo htmlspecialchars($item['name']); ?></div>
                                        <small class="text-muted">Qty: <?php echo $item['quantity']; ?></small>
                                    </div>
                                </div>
                                <div class="fw-semibold">$<?php echo number_format($item['price'] * $item['quantity'], 2); ?></div>
                            </div>
                            <?php endforeach; ?>
                            
                            <div class="d-flex justify-content-between align-items-center py-3 border-top">
                                <div class="fw-bold">Total</div>
                                <div class="fw-bold h5 mb-0">$<?php echo number_format($cartTotal, 2); ?></div>
                            </div>
                        </div>
                    </div>

                    <!-- Submit -->
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center">
                            <a href="cart.php" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i>Back to Cart
                            </a>
                            <button type="submit" name="place_order" class="btn btn-brand btn-lg">
                                <i class="bi bi-check-circle me-1"></i>Place Order
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
