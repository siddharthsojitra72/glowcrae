<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$productId = (int)($_POST['product_id'] ?? 0);
$quantity = (int)($_POST['quantity'] ?? 1);
$userId = is_logged_in() ? ($_SESSION['user']['id'] ?? null) : null;

if (!$productId || $quantity <= 0) {
    echo json_encode(['success' => false, 'message' => 'Invalid product or quantity']);
    exit;
}

// Check if product exists and has stock
$product = getProductBySlug($_POST['product_slug'] ?? '');
if (!$product) {
    // Try to get product by ID if slug not provided
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
    $stmt->execute([$productId]);
    $product = $stmt->fetch();
}

if (!$product) {
    echo json_encode(['success' => false, 'message' => 'Product not found']);
    exit;
}

if ($product['stock_quantity'] < $quantity) {
    echo json_encode(['success' => false, 'message' => 'Insufficient stock available']);
    exit;
}

try {
    addToCart($productId, $quantity, $userId);
    
    // Get updated cart count
    $cartCount = getCartItemCount($userId);
    
    echo json_encode([
        'success' => true,
        'message' => 'Product added to cart successfully!',
        'cart_count' => $cartCount,
        'product_name' => $product['name']
    ]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Failed to add product to cart']);
}
?>
