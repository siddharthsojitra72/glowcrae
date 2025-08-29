<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

// Require user to be logged in
require_login();

$user = $_SESSION['user'];

// Get user's order history
$stmt = $pdo->prepare("SELECT o.*, COUNT(oi.id) as item_count FROM orders o 
                       LEFT JOIN order_items oi ON o.id = oi.order_id 
                       WHERE o.customer_email = ? 
                       GROUP BY o.id 
                       ORDER BY o.created_at DESC");
$stmt->execute([$user['email']]);
$orders = $stmt->fetchAll();

$pageTitle = 'My Account - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<section class="account-section py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="h3 fw-bold">My Account</h1>
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-person fs-5" style="color: #AB8872;"></i>
                        <a href="logout.php" class="from-link">Log out</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Order History -->
            <div class="col-lg-8">
                <div class="info-box">
                    <h2 class="h5 mb-3">Order History</h2>
                    
                    <?php if (empty($orders)): ?>
                        <div class="text-center py-4">
                            <i class="bi bi-bag display-4 text-muted"></i>
                            <p class="text-muted mt-2">You haven't placed any orders yet.</p>
                            <a href="index.php" class="btn btn-brand">Start Shopping</a>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Order #</th>
                                        <th>Date</th>
                                        <th>Items</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($order['order_number']); ?></strong>
                                        </td>
                                        <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                        <td><?php echo $order['item_count']; ?> items</td>
                                        <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                        <td>
                                            <span class="badge bg-<?php 
                                                echo $order['status'] === 'completed' ? 'success' : 
                                                    ($order['status'] === 'pending' ? 'warning' : 'secondary'); 
                                            ?>">
                                                <?php echo ucfirst($order['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-brand" onclick="viewOrder('<?php echo $order['order_number']; ?>')">
                                                View Details
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Account Details -->
            <div class="col-lg-4">
                <div class="info-box">
                    <h2 class="h5 mb-3">Account Details</h2>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">Name</label>
                        <p class="mb-1 fw-semibold"><?php echo htmlspecialchars($user['name']); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">Email</label>
                        <p class="mb-1"><?php echo htmlspecialchars($user['email']); ?></p>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small text-muted">Member Since</label>
                        <p class="mb-1"><?php echo date('F Y', strtotime($user['created_at'])); ?></p>
                    </div>

                    <?php if ($user['is_admin']): ?>
                    <div class="mb-3">
                        <span class="badge bg-success">Admin User</span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-grid gap-2">
                        <button class="btn btn-outline-brand" onclick="editProfile()">Edit Profile</button>
                        <?php if ($user['is_admin']): ?>
                        <a href="admin.php" class="btn btn-outline-secondary">Admin Panel</a>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="info-box mt-3">
                    <h3 class="h6 mb-3">Quick Stats</h3>
                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="p-2 bg-light rounded">
                                <div class="fw-bold text-brand"><?php echo count($orders); ?></div>
                                <small class="text-muted">Total Orders</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 bg-light rounded">
                                <div class="fw-bold text-brand">
                                    $<?php echo number_format(array_sum(array_column($orders, 'total_amount')), 2); ?>
                                </div>
                                <small class="text-muted">Total Spent</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Order Details Modal -->
<div class="modal fade" id="orderModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Order Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="orderDetails">
                <div class="text-center py-3">
                    <div class="spinner-border text-brand" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function viewOrder(orderNumber) {
    const modal = new bootstrap.Modal(document.getElementById('orderModal'));
    modal.show();
    
    // Load order details via AJAX (simplified for demo)
    document.getElementById('orderDetails').innerHTML = `
        <div class="text-center py-4">
            <h6>Order #${orderNumber}</h6>
            <p class="text-muted">Order details would be loaded here via AJAX in a full implementation.</p>
            <p class="small">This is a demo - order tracking and detailed views can be implemented as needed.</p>
        </div>
    `;
}

function editProfile() {
    alert('Profile editing functionality would be implemented here. This could include updating name, email, password, and shipping addresses.');
}
</script>

<?php include __DIR__ . '/inc/footer.php'; ?>
