<?php
require_once __DIR__ . '/inc/init.php';
require_once __DIR__ . '/inc/db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
    exit;
}

$userId = $_SESSION['user']['id'];
$password = $_POST['password'] ?? '';
$confirmation = $_POST['confirmation'] ?? '';

// Validate required fields
if (empty($password) || empty($confirmation)) {
    echo json_encode(['success' => false, 'message' => 'Password and confirmation required']);
    exit;
}

// Check confirmation text
if (strtolower($confirmation) !== 'delete my account') {
    echo json_encode(['success' => false, 'message' => 'Please type "DELETE MY ACCOUNT" to confirm']);
    exit;
}

try {
    // Verify password
    $stmt = $pdo->prepare("SELECT password_hash FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch();
    
    if (!password_verify($password, $user['password_hash'])) {
        echo json_encode(['success' => false, 'message' => 'Incorrect password']);
        exit;
    }
    
    // Begin transaction for safe deletion
    $pdo->beginTransaction();
    
    // Delete user's cart items
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE user_id = ?");
    $stmt->execute([$userId]);
    
    // Delete user's reviews
    $stmt = $pdo->prepare("DELETE FROM reviews WHERE user_id = ?");
    $stmt->execute([$userId]);
    
    // Update orders to remove user association (keep order history for business records)
    $stmt = $pdo->prepare("UPDATE orders SET user_id = NULL WHERE user_id = ?");
    $stmt->execute([$userId]);
    
    // Delete the user account
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    
    // Commit transaction
    $pdo->commit();
    
    // Destroy session
    session_destroy();
    
    echo json_encode(['success' => true, 'message' => 'Account deleted successfully']);
    
} catch (Exception $e) {
    // Rollback on error
    $pdo->rollback();
    echo json_encode(['success' => false, 'message' => 'Error deleting account. Please try again.']);
}
?>
