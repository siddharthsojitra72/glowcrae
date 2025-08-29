<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Please login to manage wishlist']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$userId = $_SESSION['user']['id'];
$productId = (int)($_POST['product_id'] ?? 0);
$action = $_POST['action'] ?? 'toggle';

if (!$productId) {
    echo json_encode(['success' => false, 'message' => 'Invalid product ID']);
    exit;
}

try {
    // Check if product exists
    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ? AND is_active = 1");
    $stmt->execute([$productId]);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Product not found']);
        exit;
    }
    
    $isInWishlist = isInWishlist($productId, $userId);
    
    if ($action === 'add' || ($action === 'toggle' && !$isInWishlist)) {
        if ($isInWishlist) {
            echo json_encode(['success' => false, 'message' => 'Product already in wishlist']);
        } else {
            $success = addToWishlist($productId, $userId);
            if ($success) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Added to wishlist',
                    'action' => 'added',
                    'wishlistCount' => getWishlistCount($userId)
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to add to wishlist']);
            }
        }
    } else if ($action === 'remove' || ($action === 'toggle' && $isInWishlist)) {
        if (!$isInWishlist) {
            echo json_encode(['success' => false, 'message' => 'Product not in wishlist']);
        } else {
            $success = removeFromWishlist($productId, $userId);
            if ($success) {
                echo json_encode([
                    'success' => true, 
                    'message' => 'Removed from wishlist',
                    'action' => 'removed',
                    'wishlistCount' => getWishlistCount($userId)
                ]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to remove from wishlist']);
            }
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid action']);
    }
    
} catch (Exception $e) {
    error_log("Wishlist toggle error: " . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>
