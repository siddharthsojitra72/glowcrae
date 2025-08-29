<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $itemId = (int)$_POST['item_id'];
    $quantity = (int)$_POST['quantity'];
    
    if ($itemId && $quantity > 0) {
        try {
            // Update quantity in database
            $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ?, updated_at = datetime('now') WHERE id = ?");
            $stmt->execute([$quantity, $itemId]);
            
            // Get updated cart totals
            $cartTotal = getCartTotal();
            $cartCount = getCartItemCount();
            
            // Get updated item total
            $stmt = $pdo->prepare("SELECT ci.*, p.price FROM cart_items ci JOIN products p ON ci.product_id = p.id WHERE ci.id = ?");
            $stmt->execute([$itemId]);
            $item = $stmt->fetch();
            
            $itemTotal = $item ? $item['price'] * $item['quantity'] : 0;
            
            echo json_encode([
                'success' => true,
                'cartTotal' => number_format($cartTotal, 2),
                'cartCount' => $cartCount,
                'itemTotal' => number_format($itemTotal, 2)
            ]);
        } catch (Exception $e) {
            echo json_encode(['success' => false, 'error' => 'Failed to update quantity']);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid data']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request method']);
}
?>
