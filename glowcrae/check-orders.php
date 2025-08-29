<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

echo "=== CHECKING ORDERS ===\n\n";

// Check all orders
$stmt = $pdo->query("SELECT * FROM orders");
$orders = $stmt->fetchAll();

echo "Total orders in database: " . count($orders) . "\n\n";

if (empty($orders)) {
    echo "No orders found in database.\n";
} else {
    foreach ($orders as $order) {
        echo "Order Details:\n";
        echo "  - Order Number: {$order['order_number']}\n";
        echo "  - User ID: " . ($order['user_id'] ?? 'NULL') . "\n";
        echo "  - Customer: {$order['customer_name']}\n";
        echo "  - Email: {$order['customer_email']}\n";
        echo "  - Total: $" . number_format($order['total_amount'], 2) . "\n";
        echo "  - Status: {$order['status']}\n";
        echo "  - Created: {$order['created_at']}\n";
        echo "\n";
    }
}

// Check current user session
echo "Current user session:\n";
if (isset($_SESSION['user'])) {
    echo "  - User ID: {$_SESSION['user']['id']}\n";
    echo "  - Name: {$_SESSION['user']['name']}\n";
    echo "  - Email: {$_SESSION['user']['email']}\n";
    
    // Check orders for this user
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ?");
    $stmt->execute([$_SESSION['user']['id']]);
    $userOrders = $stmt->fetchAll();
    
    echo "  - Orders for this user: " . count($userOrders) . "\n";
} else {
    echo "  - No user logged in\n";
}
?>
