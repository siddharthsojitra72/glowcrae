<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

// Check if user is admin (for now, just check if logged in)
require_login();

// Handle product operations
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_product'])) {
        $name = trim($_POST['name']);
        $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9 ]/', '', $name)));
        $description = trim($_POST['description']);
        $short_description = trim($_POST['short_description']);
        $price = (float)$_POST['price'];
        $compare_price = !empty($_POST['compare_price']) ? (float)$_POST['compare_price'] : null;
        $sku = trim($_POST['sku']);
        $stock_quantity = (int)$_POST['stock_quantity'];
        $category_id = !empty($_POST['category_id']) ? (int)$_POST['category_id'] : null;
        $image_url = trim($_POST['image_url']);
        $is_featured = isset($_POST['is_featured']) ? 1 : 0;
        
        $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, short_description, price, compare_price, sku, stock_quantity, category_id, image_url, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $slug, $description, $short_description, $price, $compare_price, $sku, $stock_quantity, $category_id, $image_url, $is_featured]);
        
        header('Location: ' . $_SERVER['REQUEST_URI'] . '?success=product_added');
        exit;
    }
    
    if (isset($_POST['add_category'])) {
        $name = trim($_POST['cat_name']);
        $slug = strtolower(str_replace(' ', '-', preg_replace('/[^A-Za-z0-9 ]/', '', $name)));
        $description = trim($_POST['cat_description']);
        
        $stmt = $pdo->prepare("INSERT INTO categories (name, slug, description) VALUES (?, ?, ?)");
        $stmt->execute([$name, $slug, $description]);
        
        header('Location: ' . $_SERVER['REQUEST_URI'] . '?success=category_added');
        exit;
    }
}

// Get data for display
$products = getProducts();
$categories = getCategories();
$orders = $pdo->query("SELECT o.*, COUNT(oi.id) as item_count FROM orders o LEFT JOIN order_items oi ON o.id = oi.order_id GROUP BY o.id ORDER BY o.created_at DESC LIMIT 10")->fetchAll();

$pageTitle = 'Admin Panel - GLOWCARE';
include __DIR__ . '/inc/header.php';
?>

<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold">Admin Panel</h1>
        <span class="badge bg-success">Welcome, <?php echo htmlspecialchars($_SESSION['user']['name']); ?></span>
    </div>

    <?php if (isset($_GET['success'])): ?>
    <div class="alert alert-success">
        <?php 
        switch($_GET['success']) {
            case 'product_added': echo 'Product added successfully!'; break;
            case 'category_added': echo 'Category added successfully!'; break;
        }
        ?>
    </div>
    <?php endif; ?>

    <!-- Navigation Tabs -->
    <ul class="nav nav-tabs mb-4" id="adminTabs" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="products-tab" data-bs-toggle="tab" data-bs-target="#products" type="button" role="tab">
                Products (<?php echo count($products); ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="categories-tab" data-bs-toggle="tab" data-bs-target="#categories" type="button" role="tab">
                Categories (<?php echo count($categories); ?>)
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="orders-tab" data-bs-toggle="tab" data-bs-target="#orders" type="button" role="tab">
                Orders (<?php echo count($orders); ?>)
            </button>
        </li>
    </ul>

    <div class="tab-content" id="adminTabContent">
        <!-- Products Tab -->
        <div class="tab-pane fade show active" id="products" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="info-box">
                        <h3 class="h5 mb-3">Add New Product</h3>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Product Name</label>
                                <input type="text" name="name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Short Description</label>
                                <textarea name="short_description" class="form-control" rows="2"></textarea>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Full Description</label>
                                <textarea name="description" class="form-control" rows="3"></textarea>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label class="form-label">Price ($)</label>
                                        <input type="number" name="price" class="form-control" step="0.01" required>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label class="form-label">Compare Price ($)</label>
                                        <input type="number" name="compare_price" class="form-control" step="0.01">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label class="form-label">SKU</label>
                                        <input type="text" name="sku" class="form-control">
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="mb-3">
                                        <label class="form-label">Stock</label>
                                        <input type="number" name="stock_quantity" class="form-control" value="0">
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Category</label>
                                <select name="category_id" class="form-control">
                                    <option value="">Select Category</option>
                                    <?php foreach ($categories as $cat): ?>
                                    <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['name']); ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Image URL</label>
                                <input type="text" name="image_url" class="form-control" placeholder="assets/product-image.jpg">
                            </div>
                            <div class="mb-3 form-check">
                                <input type="checkbox" name="is_featured" class="form-check-input" id="featured">
                                <label class="form-check-label" for="featured">Featured Product</label>
                            </div>
                            <button type="submit" name="add_product" class="btn btn-brand w-100">Add Product</button>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="info-box">
                        <h3 class="h5 mb-3">Existing Products</h3>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Name</th>
                                        <th>Price</th>
                                        <th>Stock</th>
                                        <th>Category</th>
                                        <th>Featured</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td>
                                            <img src="<?php echo htmlspecialchars($product['image_url']); ?>" alt="" style="width: 40px; height: 40px; object-fit: cover;" class="rounded">
                                        </td>
                                        <td>
                                            <strong><?php echo htmlspecialchars($product['name']); ?></strong><br>
                                            <small class="text-muted"><?php echo htmlspecialchars($product['sku']); ?></small>
                                        </td>
                                        <td>
                                            $<?php echo number_format($product['price'], 2); ?>
                                            <?php if ($product['compare_price']): ?>
                                            <br><small class="text-muted text-decoration-line-through">$<?php echo number_format($product['compare_price'], 2); ?></small>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo $product['stock_quantity']; ?></td>
                                        <td><?php echo htmlspecialchars($product['category_name'] ?: 'None'); ?></td>
                                        <td><?php echo $product['is_featured'] ? '⭐' : ''; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Categories Tab -->
        <div class="tab-pane fade" id="categories" role="tabpanel">
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="info-box">
                        <h3 class="h5 mb-3">Add New Category</h3>
                        <form method="post">
                            <div class="mb-3">
                                <label class="form-label">Category Name</label>
                                <input type="text" name="cat_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Description</label>
                                <textarea name="cat_description" class="form-control" rows="3"></textarea>
                            </div>
                            <button type="submit" name="add_category" class="btn btn-brand w-100">Add Category</button>
                        </form>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="info-box">
                        <h3 class="h5 mb-3">Existing Categories</h3>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Slug</th>
                                        <th>Description</th>
                                        <th>Products</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($categories as $category): ?>
                                    <?php 
                                    $productCount = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
                                    $productCount->execute([$category['id']]);
                                    $count = $productCount->fetchColumn();
                                    ?>
                                    <tr>
                                        <td><strong><?php echo htmlspecialchars($category['name']); ?></strong></td>
                                        <td><code><?php echo htmlspecialchars($category['slug']); ?></code></td>
                                        <td><?php echo htmlspecialchars($category['description']); ?></td>
                                        <td><?php echo $count; ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Tab -->
        <div class="tab-pane fade" id="orders" role="tabpanel">
            <div class="info-box">
                <h3 class="h5 mb-3">Recent Orders</h3>
                <?php if (empty($orders)): ?>
                <div class="text-center py-4">
                    <i class="bi bi-receipt display-4 text-muted"></i>
                    <p class="text-muted mt-2">No orders yet</p>
                </div>
                <?php else: ?>
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Order #</th>
                                <th>Customer</th>
                                <th>Items</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong><?php echo htmlspecialchars($order['order_number']); ?></strong></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td><?php echo $order['item_count']; ?> items</td>
                                <td>$<?php echo number_format($order['total_amount'], 2); ?></td>
                                <td>
                                    <span class="badge bg-<?php echo $order['status'] === 'completed' ? 'success' : ($order['status'] === 'pending' ? 'warning' : 'secondary'); ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('M j, Y', strtotime($order['created_at'])); ?></td>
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

<?php include __DIR__ . '/inc/footer.php'; ?>
