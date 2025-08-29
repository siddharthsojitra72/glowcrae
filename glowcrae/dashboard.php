<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';
require_login();
$user = $_SESSION['user'];
$pageTitle = 'My Account - GLOWCARE';

// Get user's recent orders (including orders by email if user_id is null)
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? OR (user_id IS NULL AND customer_email = ?) ORDER BY created_at DESC LIMIT 3");
$stmt->execute([$user['id'], $user['email']]);
$recentOrders = $stmt->fetchAll();

// Get cart count
$cartCount = getCartItemCount();

include __DIR__ . '/inc/header.php';
?>

<!-- Breadcrumb -->
<nav aria-label="breadcrumb" class="py-3" style="background-color: #f8f9fa;">
    <div class="container">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?php echo $basePath; ?>/index.php" class="text-decoration-none">Home</a></li>
            <li class="breadcrumb-item active" aria-current="page">My Account</li>
        </ol>
    </div>
</nav>

<section class="py-5">
    <div class="container">
        <!-- Welcome Header -->
        <div class="row mb-5">
            <div class="col-12">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <div>
                        <h1 class="h3 fw-bold mb-2">Welcome back, <?php echo htmlspecialchars($user['name']); ?>! 👋</h1>
                        <p class="text-muted mb-0">Manage your account and track your orders</p>
                    </div>
                    <div class="d-none d-md-block">
                        <img src="<?php echo $basePath; ?>/assets/GLOWCARE.svg" alt="Glowcare" style="height: 40px; opacity: 0.7;">
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row g-4 mb-5">
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-bag-check fs-1 text-success"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-1"><?php echo count($recentOrders); ?></h3>
                        <p class="text-muted small mb-0">Total Orders</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-cart3 fs-1 text-primary"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-1"><?php echo $cartCount; ?></h3>
                        <p class="text-muted small mb-0">Items in Cart</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-heart fs-1 text-danger"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-1"><?php echo getWishlistCount($user['id']); ?></h3>
                        <p class="text-muted small mb-0">Wishlist Items</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <i class="bi bi-star fs-1 text-warning"></i>
                        </div>
                        <h3 class="h4 fw-bold mb-1">VIP</h3>
                        <p class="text-muted small mb-0">Member Status</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="row g-4">
            <!-- Account Information -->
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bi bi-person-circle me-2 text-primary"></i>
                            Account Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Full Name</label>
                            <p class="mb-0" data-user-name><?php echo htmlspecialchars($user['name']); ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Email Address</label>
                            <p class="mb-0" data-user-email><?php echo htmlspecialchars($user['email']); ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Phone Number</label>
                            <p class="mb-0" data-user-phone><?php echo !empty($user['phone']) ? htmlspecialchars($user['phone']) : 'Not provided'; ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Address</label>
                            <p class="mb-0" data-user-address><?php 
                                $address = '';
                                if (!empty($user['address'])) $address .= $user['address'];
                                if (!empty($user['city'])) $address .= ($address ? ', ' : '') . $user['city'];
                                if (!empty($user['state'])) $address .= ($address ? ', ' : '') . $user['state'];
                                if (!empty($user['postal_code'])) $address .= ($address ? ' ' : '') . $user['postal_code'];
                                echo $address ? htmlspecialchars($address) : 'Not provided';
                            ?></p>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-muted">Member Since</label>
                            <p class="mb-0"><?php echo isset($user['created_at']) && $user['created_at'] ? date('F Y', strtotime($user['created_at'])) : 'Recently'; ?></p>
                        </div>
                        <div class="d-grid gap-2">
                            <button class="btn btn-outline-primary" id="editProfileBtn">Edit Profile</button>
                            <a href="<?php echo $basePath; ?>/logout.php" class="btn btn-outline-secondary">
                                <i class="bi bi-box-arrow-right me-1"></i>Logout
                            </a>
                            <button class="btn btn-outline-danger btn-sm" id="deleteAccountBtn">
                                <i class="bi bi-trash me-1"></i>Delete Account
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-white border-0 pb-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title mb-0 d-flex align-items-center">
                                <i class="bi bi-bag me-2 text-success"></i>
                                Recent Orders
                            </h5>
                            <a href="#" class="btn btn-sm btn-outline-primary">View All</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentOrders)): ?>
                            <div class="text-center py-5">
                                <i class="bi bi-bag-x fs-1 text-muted mb-3"></i>
                                <h6 class="text-muted mb-3">No orders yet</h6>
                                <p class="text-muted small mb-4">Start shopping to see your orders here</p>
                                <a href="<?php echo $basePath; ?>/index.php" class="btn btn-primary">
                                    <i class="bi bi-bag-plus me-2"></i>Start Shopping
                                </a>
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Order #</th>
                                            <th>Date</th>
                                            <th>Status</th>
                                            <th>Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentOrders as $order): ?>
                                        <tr>
                                            <td class="fw-semibold">#<?php echo $order['order_number']; ?></td>
                                            <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
                                            <td>
                                                <span class="badge bg-success">Completed</span>
                                            </td>
                                            <td class="fw-semibold">$<?php echo number_format($order['total_amount'], 2); ?></td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-primary view-order-btn" data-order-id="<?php echo $order['id']; ?>">View</button>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mt-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-0 pb-0">
                        <h5 class="card-title mb-0 d-flex align-items-center">
                            <i class="bi bi-lightning me-2 text-warning"></i>
                            Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-3 col-6">
                                <a href="<?php echo $basePath; ?>/cart.php" class="btn btn-outline-primary w-100 py-3">
                                    <i class="bi bi-cart3 fs-4 d-block mb-2"></i>
                                    <span class="small">View Cart</span>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="<?php echo $basePath; ?>/index.php" class="btn btn-outline-success w-100 py-3">
                                    <i class="bi bi-bag-plus fs-4 d-block mb-2"></i>
                                    <span class="small">Shop Now</span>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="<?php echo $basePath; ?>/contact.php" class="btn btn-outline-info w-100 py-3">
                                    <i class="bi bi-headset fs-4 d-block mb-2"></i>
                                    <span class="small">Support</span>
                                </a>
                            </div>
                            <div class="col-md-3 col-6">
                                <a href="<?php echo $basePath; ?>/wishlist.php" class="btn btn-outline-warning w-100 py-3">
                                    <i class="bi bi-heart fs-4 d-block mb-2"></i>
                                    <span class="small">Wishlist</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Order Details Modal -->
<div class="modal fade" id="orderDetailsModal" tabindex="-1" aria-labelledby="orderDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header">
                <h5 class="modal-title" id="orderDetailsModalLabel">
                    <i class="bi bi-receipt me-2"></i>Order Details
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="orderDetailsContent">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-2 text-muted">Loading order details...</p>
                </div>
            </div>
            <div class="modal-footer bg-light border-0">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                    <i class="bi bi-x-circle me-1"></i>Close
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Handle view order button clicks
document.addEventListener('click', function(e) {
    if (e.target.classList.contains('view-order-btn')) {
        const orderId = e.target.getAttribute('data-order-id');
        showOrderDetails(orderId);
    }
});

function showOrderDetails(orderId) {
    // Show modal
    const modal = new bootstrap.Modal(document.getElementById('orderDetailsModal'));
    modal.show();
    
    // Reset content to loading state
    document.getElementById('orderDetailsContent').innerHTML = `
        <div class="text-center py-4">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="mt-2 text-muted">Loading order details...</p>
        </div>
    `;
    
    // Fetch order details
    fetch(`get-order-details.php?order_id=${orderId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                displayOrderDetails(data.order, data.items);
            } else {
                document.getElementById('orderDetailsContent').innerHTML = `
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        ${data.message}
                    </div>
                `;
            }
        })
        .catch(error => {
            document.getElementById('orderDetailsContent').innerHTML = `
                <div class="alert alert-danger">
                    <i class="bi bi-exclamation-triangle me-2"></i>
                    Error loading order details. Please try again.
                </div>
            `;
        });
}

function displayOrderDetails(order, items) {
    const orderDate = new Date(order.created_at).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
    
    let itemsHtml = '';
    items.forEach(item => {
        itemsHtml += `
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <div class="d-flex align-items-center">
                    <div class="position-relative me-3">
                        <img src="${item.image_url}" alt="${item.name}" class="rounded shadow-sm" style="width: 60px; height: 60px; object-fit: cover;">
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-secondary" style="font-size: 0.7rem;">${item.quantity}</span>
                    </div>
                    <div>
                        <h6 class="mb-1 fw-semibold">${item.name}</h6>
                        <div class="d-flex align-items-center">
                            <small class="text-muted me-2">$${parseFloat(item.price).toFixed(2)} each</small>
                            <small class="badge bg-light text-dark">×${item.quantity}</small>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <div class="fw-bold h6 mb-0">$${parseFloat(item.total).toFixed(2)}</div>
                </div>
            </div>
        `;
    });
    
    document.getElementById('orderDetailsContent').innerHTML = `
        <!-- Order Header -->
        <div class="text-center mb-4 pb-3 border-bottom">
            <h4 class="mb-2">${order.order_number}</h4>
            <p class="text-muted mb-0">Placed on ${orderDate}</p>
        </div>
        
        <div class="row g-4">
            <!-- Order Information -->
            <div class="col-md-6">
                <div class="card h-100 border-0" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="card-body p-4">
                        <h6 class="card-title mb-3">
                            <i class="bi bi-info-circle me-2"></i>Order Information
                        </h6>
                        <div class="space-y-3">
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="text-muted">Status:</span>
                                <span class="badge bg-success px-3 py-2">${order.status.charAt(0).toUpperCase() + order.status.slice(1)}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <span class="text-muted">Payment Method:</span>
                                <span class="fw-semibold">${order.payment_method.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase())}</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center py-2">
                                <span class="text-muted">Total Amount:</span>
                                <span class="fw-bold h5 mb-0">$${parseFloat(order.total_amount).toFixed(2)}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Customer Information -->
            <div class="col-md-6">
                <div class="card h-100 border-0" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);">
                    <div class="card-body p-4">
                        <h6 class="card-title mb-3">
                            <i class="bi bi-person me-2"></i>Customer Information
                        </h6>
                        <div class="space-y-3">
                            <div class="mb-3">
                                <small class="text-muted d-block">Full Name</small>
                                <span class="fw-semibold">${order.customer_name}</span>
                            </div>
                            <div class="mb-3">
                                <small class="text-muted d-block">Email Address</small>
                                <span class="fw-semibold">${order.customer_email}</span>
                            </div>
                            <div class="mb-0">
                                <small class="text-muted d-block">Shipping Address</small>
                                <span class="fw-semibold">${order.shipping_address}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Order Items -->
        <div class="mt-4">
            <h6 class="mb-3">
                <i class="bi bi-bag me-2"></i>Order Items
            </h6>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    ${itemsHtml}
                </div>
                <div class="card-footer bg-light d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Total Amount</span>
                    <span class="fw-bold h4 mb-0">$${parseFloat(order.total_amount).toFixed(2)}</span>
                </div>
            </div>
        </div>
    `;
}

// Handle edit profile button click
document.getElementById('editProfileBtn').addEventListener('click', function() {
    showEditProfileModal();
});

// Handle delete account button click
document.getElementById('deleteAccountBtn').addEventListener('click', function() {
    showDeleteAccountModal();
});

function showEditProfileModal() {
    const modal = new bootstrap.Modal(document.getElementById('editProfileModal'));
    modal.show();
}

function updateProfile() {
    const form = document.getElementById('editProfileForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('updateProfileBtn');
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';
    
    fetch('update-profile.php', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        console.log('Response status:', response.status);
        return response.json();
    })
    .then(data => {
        console.log('Response data:', data);
        if (data.success) {
            // Update displayed information
            document.querySelector('[data-user-name]').textContent = formData.get('name');
            document.querySelector('[data-user-email]').textContent = formData.get('email');
            document.querySelector('[data-user-phone]').textContent = formData.get('phone') || 'Not provided';
            
            // Update address display
            const address = formData.get('address');
            const city = formData.get('city');
            const state = formData.get('state');
            const postalCode = formData.get('postal_code');
            let fullAddress = '';
            if (address) fullAddress += address;
            if (city) fullAddress += (fullAddress ? ', ' : '') + city;
            if (state) fullAddress += (fullAddress ? ', ' : '') + state;
            if (postalCode) fullAddress += (fullAddress ? ' ' : '') + postalCode;
            document.querySelector('[data-user-address]').textContent = fullAddress || 'Not provided';
            
            // Show success message
            showAlert('success', data.message);
            
            // Close modal
            bootstrap.Modal.getInstance(document.getElementById('editProfileModal')).hide();
            
            // Don't reset form - keep the updated data visible
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        showAlert('danger', 'Error updating profile. Please try again.');
    })
    .finally(() => {
        // Reset button state
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-check-circle me-1"></i>Update Profile';
    });
}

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

function showDeleteAccountModal() {
    const modal = new bootstrap.Modal(document.getElementById('deleteAccountModal'));
    modal.show();
}

function deleteAccount() {
    const form = document.getElementById('deleteAccountForm');
    const formData = new FormData(form);
    const submitBtn = document.getElementById('deleteAccountBtn2');
    
    // Show loading state
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Deleting...';
    
    fetch('delete-account.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success message and redirect
            showAlert('success', data.message);
            setTimeout(() => {
                window.location.href = 'index.php';
            }, 2000);
        } else {
            showAlert('danger', data.message);
        }
    })
    .catch(error => {
        showAlert('danger', 'Error deleting account. Please try again.');
    })
    .finally(() => {
        // Reset button state
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-trash me-1"></i>Delete My Account';
    });
}
</script>

<!-- Edit Profile Modal -->
<div class="modal fade" id="editProfileModal" tabindex="-1" aria-labelledby="editProfileModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header">
                <h5 class="modal-title" id="editProfileModalLabel">
                    <i class="bi bi-person-gear me-2"></i>Edit Profile
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editProfileForm" onsubmit="event.preventDefault(); updateProfile();">
                <div class="modal-body">
                    <div class="row g-4">
                        <!-- Personal Information Section -->
                        <div class="col-12">
                            <h6 class="text-primary mb-3 border-bottom pb-2">
                                <i class="bi bi-person me-2"></i>Personal Information
                            </h6>
                        </div>
                        <div class="col-md-4">
                            <label for="name" class="form-label fw-semibold">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="email" class="form-label fw-semibold">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                        </div>
                        <div class="col-md-4">
                            <label for="phone" class="form-label fw-semibold">Phone Number</label>
                            <input type="tel" class="form-control" id="phone" name="phone" value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" placeholder="Enter your phone number">
                        </div>
                        
                        <!-- Address Information Section -->
                        <div class="col-12">
                            <h6 class="text-primary mb-3 border-bottom pb-2">
                                <i class="bi bi-geo-alt me-2"></i>Address Information
                            </h6>
                        </div>
                        <div class="col-12">
                            <label for="address" class="form-label fw-semibold">Street Address</label>
                            <textarea class="form-control" id="address" name="address" rows="2" placeholder="Enter your street address"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                        </div>
                        <div class="col-md-4">
                            <label for="city" class="form-label fw-semibold">City</label>
                            <input type="text" class="form-control" id="city" name="city" value="<?php echo htmlspecialchars($user['city'] ?? ''); ?>" placeholder="Enter your city">
                        </div>
                        <div class="col-md-4">
                            <label for="state" class="form-label fw-semibold">State</label>
                            <input type="text" class="form-control" id="state" name="state" value="<?php echo htmlspecialchars($user['state'] ?? ''); ?>" placeholder="Enter your state">
                        </div>
                        <div class="col-md-4">
                            <label for="postal_code" class="form-label fw-semibold">Postal Code</label>
                            <input type="text" class="form-control" id="postal_code" name="postal_code" value="<?php echo htmlspecialchars($user['postal_code'] ?? ''); ?>" placeholder="Enter your postal code">
                        </div>
                        <!-- Security Section -->
                        <div class="col-12">
                            <h6 class="text-primary mb-3 border-bottom pb-2">
                                <i class="bi bi-shield-lock me-2"></i>Security Settings (Optional)
                            </h6>
                        </div>
                        <div class="col-md-6">
                            <label for="current_password" class="form-label fw-semibold">Current Password</label>
                            <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Enter current password to change">
                        </div>
                        <div class="col-md-6">
                            <label for="new_password" class="form-label fw-semibold">New Password</label>
                            <input type="password" class="form-control" id="new_password" name="new_password" placeholder="Enter new password">
                            <div class="form-text">Leave blank to keep current password</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-primary" id="updateProfileBtn">
                        <i class="bi bi-check-circle me-1"></i>Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1" aria-labelledby="deleteAccountModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteAccountModalLabel">
                    <i class="bi bi-exclamation-triangle me-2"></i>Delete Account
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="deleteAccountForm" onsubmit="event.preventDefault(); deleteAccount();">
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>
                        <strong>Warning!</strong> This action cannot be undone. Your account and all associated data will be permanently deleted.
                    </div>
                    
                    <div class="mb-3">
                        <h6 class="text-danger mb-3">What will be deleted:</h6>
                        <ul class="text-muted small">
                            <li>Your account and profile information</li>
                            <li>Shopping cart items</li>
                            <li>Product reviews and ratings</li>
                            <li>Account preferences and settings</li>
                        </ul>
                        <p class="text-muted small mb-0"><strong>Note:</strong> Order history will be preserved for business records but will no longer be associated with your account.</p>
                    </div>
                    
                    <div class="row g-3">
                        <div class="col-12">
                            <label for="delete_password" class="form-label fw-semibold">Enter your password to confirm</label>
                            <input type="password" class="form-control" id="delete_password" name="password" required placeholder="Your current password">
                        </div>
                        <div class="col-12">
                            <label for="delete_confirmation" class="form-label fw-semibold">Type "DELETE MY ACCOUNT" to confirm</label>
                            <input type="text" class="form-control" id="delete_confirmation" name="confirmation" required placeholder="DELETE MY ACCOUNT">
                            <div class="form-text">This confirmation is case-insensitive</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </button>
                    <button type="submit" class="btn btn-danger" id="deleteAccountBtn2">
                        <i class="bi bi-trash me-1"></i>Delete My Account
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/inc/footer.php'; ?>
