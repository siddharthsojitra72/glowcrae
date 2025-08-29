<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

$orderNumber = $_GET['order'] ?? '';

if (empty($orderNumber)) {
    header('Location: index.php');
    exit;
}

// Get order details
$stmt = $pdo->prepare("SELECT * FROM orders WHERE order_number = ?");
$stmt->execute([$orderNumber]);
$order = $stmt->fetch();

if (!$order) {
    header('Location: index.php');
    exit;
}

$pageTitle = 'Order Confirmation - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 text-center">
                <div class="info-box">
                    <div class="mb-4">
                        <i class="bi bi-check-circle-fill text-success display-1"></i>
                    </div>
                    
                    <h1 class="h3 fw-bold mb-3">Order Confirmed!</h1>
                    <p class="text-muted mb-4">Thank you for your order. We've received your payment and will begin processing your order shortly.</p>
                    
                    <div class="bg-light rounded p-4 mb-4">
                        <div class="row g-3 text-start">
                            <div class="col-6">
                                <strong>Order Number:</strong>
                            </div>
                            <div class="col-6">
                                <?php echo htmlspecialchars($order['order_number']); ?>
                            </div>
                            <div class="col-6">
                                <strong>Order Date:</strong>
                            </div>
                            <div class="col-6">
                                <?php echo date('F j, Y', strtotime($order['created_at'])); ?>
                            </div>
                            <div class="col-6">
                                <strong>Total Amount:</strong>
                            </div>
                            <div class="col-6">
                                $<?php echo number_format($order['total_amount'], 2); ?>
                            </div>
                            <div class="col-6">
                                <strong>Payment Method:</strong>
                            </div>
                            <div class="col-6">
                                <?php echo ucfirst(str_replace('_', ' ', $order['payment_method'])); ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <h3 class="h5 mb-3">What's Next?</h3>
                        <div class="row g-3 text-start">
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-1-circle-fill text-brand me-3 mt-1"></i>
                                    <div>
                                        <strong>Order Processing</strong>
                                        <div class="text-muted small">We'll prepare your items for shipment within 1-2 business days.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-2-circle-fill text-brand me-3 mt-1"></i>
                                    <div>
                                        <strong>Shipping Confirmation</strong>
                                        <div class="text-muted small">You'll receive an email with tracking information once your order ships.</div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="d-flex align-items-start">
                                    <i class="bi bi-3-circle-fill text-brand me-3 mt-1"></i>
                                    <div>
                                        <strong>Delivery</strong>
                                        <div class="text-muted small">Your order will arrive within 3-5 business days.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="d-flex flex-column flex-sm-row gap-3 justify-content-center">
                        <a href="index.php" class="btn btn-brand">Continue Shopping</a>
                        <a href="dashboard.php" class="btn btn-outline-secondary">View Account</a>
                    </div>
                    
                    <div class="mt-4 pt-4 border-top">
                        <p class="small text-muted mb-0">
                            Questions about your order? Contact us at <a href="mailto:support@glowcare.com">support@glowcare.com</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include __DIR__ . '/inc/footer.php'; ?>
